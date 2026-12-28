<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppAdSetting;
use App\Models\PointTransaction;
use App\Models\Setting;
use App\Models\Viewer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdMobSsvController extends Controller
{
    private const KEYS_URL = 'https://www.gstatic.com/admob/reward/verifier-keys.json';

    private const KEYS_CACHE = 'admob_ssv_keys';

    /**
     * Google'ın "reklam izlendi" bildirimi. Reklam puanı yalnızca buradan verilir.
     */
    public function handle(Request $request): Response
    {
        if (! $this->hasValidSignature($request)) {
            return response('invalid signature', 403);
        }

        // İmza doğruysa puan verilmese de 200 döner; tekrar denemek sonucu değiştirmez.
        $result = $this->reward($request);

        if ($result !== 'rewarded') {
            Log::info('AdMob SSV: puan verilmedi', [
                'reason' => $result,
                'user_id' => $request->query('user_id'),
                'ad_unit' => $request->query('ad_unit'),
                'transaction_id' => $request->query('transaction_id'),
            ]);
        }

        return response('ok', 200);
    }

    private function reward(Request $request): string
    {
        $userId = (string) $request->query('user_id');
        $transactionId = (string) $request->query('transaction_id');
        $adUnit = (string) $request->query('ad_unit');

        if (! ctype_digit($userId) || $transactionId === '' || $adUnit === '') {
            return 'missing_parameter';
        }

        return DB::transaction(function () use ($userId, $transactionId, $adUnit) {
            // İzleyici kilitlenir; aynı anda gelen iki bildirim sınırı aşamaz.
            $viewer = Viewer::whereKey($userId)->lockForUpdate()->first();

            if (! $viewer) {
                return 'viewer_not_found';
            }

            if (! $viewer->app->developer->isApproved()) {
                return 'app_unavailable';
            }

            if (! $this->adUnitBelongsToApp($adUnit, $viewer->app_id)) {
                return 'unknown_ad_unit';
            }

            if (PointTransaction::where('external_id', $transactionId)->exists()) {
                return 'duplicate';
            }

            $ads = $viewer->pointTransactions()->where('type', PointTransaction::TYPE_AD);

            $watchedToday = (clone $ads)->where('created_at', '>=', now()->startOfDay())->count();

            if ($watchedToday >= Setting::getInt(Setting::AD_DAILY_LIMIT)) {
                return 'daily_limit';
            }

            $last = (clone $ads)->latest()->first();
            $cooldown = Setting::getInt(Setting::AD_COOLDOWN_SECONDS);

            if ($last && now()->getTimestamp() - $last->created_at->getTimestamp() < $cooldown) {
                return 'cooldown';
            }

            PointTransaction::forceCreate([
                'app_id' => $viewer->app_id,
                'viewer_id' => $viewer->id,
                'amount' => Setting::getInt(Setting::AD_REWARD_POINTS),
                'type' => PointTransaction::TYPE_AD,
                'external_id' => $transactionId,
            ]);

            return 'rewarded';
        });
    }

    // Android ya da iOS kimliğinden biriyle eşleşmesi yeterli; diğeri boş olabilir.
    private function adUnitBelongsToApp(string $adUnit, int $appId): bool
    {
        $setting = AppAdSetting::where('app_id', $appId)->first();

        $unitIds = array_filter([
            $setting?->android_rewarded_unit_id,
            $setting?->ios_rewarded_unit_id,
        ]);

        foreach ($unitIds as $unitId) {
            // Google bildirimde "/" sonrasındaki sayıyı gönderir.
            if ($adUnit === $unitId || $adUnit === substr(strrchr($unitId, '/'), 1)) {
                return true;
            }
        }

        return false;
    }

    private function hasValidSignature(Request $request): bool
    {
        // Parametre sırası imzanın parçasıdır, bu yüzden ham sorgu okunur.
        $query = (string) $request->server('QUERY_STRING');
        $position = strpos($query, '&signature=');
        $signature = $request->query('signature');
        $keyId = $request->query('key_id');

        if ($position === false || ! is_string($signature) || ! is_string($keyId)) {
            return false;
        }

        $publicKey = $this->publicKey($keyId);

        if ($publicKey === null) {
            return false;
        }

        $content = rawurldecode(substr($query, 0, $position));
        $binary = base64_decode(strtr($signature, '-_', '+/'));

        return $binary !== false
            && openssl_verify($content, $binary, $publicKey, OPENSSL_ALGO_SHA256) === 1;
    }

    private function publicKey(string $keyId): ?string
    {
        $keys = Cache::get(self::KEYS_CACHE, []);
        $lock = self::KEYS_CACHE.'_refresh';

        // Google anahtarları değiştirir; bilinmeyen anahtarda liste yenilenir,
        // ama dakikada en fazla bir kez.
        if (! isset($keys[$keyId]) && Cache::add($lock, true, 60)) {
            try {
                $keys = Http::timeout(5)->get(self::KEYS_URL)->throw()
                    ->collect('keys')
                    ->pluck('pem', 'keyId')
                    ->all();
            } catch (Throwable $e) {
                // İndirilemediyse Google'ın sonraki denemesi yeniden indirebilsin.
                Cache::forget($lock);

                throw $e;
            }

            Cache::put(self::KEYS_CACHE, $keys, now()->addHours(24));
        }

        return $keys[$keyId] ?? null;
    }
}
