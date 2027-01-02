<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppStoreCredential;
use App\Models\Subscription;
use App\Support\GooglePlay;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Uygulamadan gelen Google Play satın alma token'ını doğrular, kaydeder ve onaylar.
     * Yeni satın alma ve geri yükleme aynı adresi kullanır.
     * Onaylanmayan satın almayı Google 3 gün sonra iade eder.
     */
    public function store(Request $request): JsonResponse
    {
        $viewer = $request->user();

        // Abonelik hesaba bağlıdır; misafir önce kayıt olmalı.
        if ($viewer->isGuest()) {
            return $this->error('account_required', 'Abonelik için giriş yapın.', 403);
        }

        $data = $request->validate([
            'purchase_token' => ['required', 'string', 'max:2000'],
        ]);

        $token = $data['purchase_token'];

        $package = AppStoreCredential::where('app_id', $viewer->app_id)->value('android_package_name');

        if (! $package) {
            return $this->error('store_not_configured', 'Mağaza ayarı eksik.', 503);
        }

        $existing = Subscription::where('token_hash', hash('sha256', $token))->first();

        // Aynı satın alma ikinci bir hesapta kullanılamaz.
        if ($existing && $existing->viewer_id !== $viewer->id) {
            return $this->error('subscription_in_use', 'Bu abonelik başka bir hesaba bağlı.', 409);
        }

        try {
            $purchase = GooglePlay::subscription($package, $token);
        } catch (RequestException $e) {
            report($e);

            // Geçersiz ya da çok eski token.
            if (in_array($e->response->status(), [400, 404, 410], true)) {
                return $this->error('invalid_purchase', 'Satın alma doğrulanamadı.', 422);
            }

            return $this->error('store_unavailable', 'Mağazaya ulaşılamadı.', 502);
        } catch (ConnectionException $e) {
            report($e);

            return $this->error('store_unavailable', 'Mağazaya ulaşılamadı.', 502);
        }

        $item = $purchase['lineItems'][0] ?? null;

        if (! $item) {
            return $this->error('invalid_purchase', 'Satın alma doğrulanamadı.', 422);
        }

        $status = $this->status($purchase['subscriptionState'] ?? '');

        $expiresAt = isset($item['expiryTime'])
            ? Carbon::parse($item['expiryTime'])->setTimezone(config('app.timezone'))
            : now();

        $subscription = $existing ?? new Subscription(['viewer_id' => $viewer->id]);

        $subscription->fill([
            'platform' => Subscription::PLATFORM_ANDROID,
            'product_id' => $item['productId'],
            'purchase_token' => $token,
            'status' => $status,
            'expires_at' => $expiresAt,
            'auto_renewing' => $item['autoRenewingPlan']['autoRenewEnabled'] ?? false,
            'verified_at' => now(),
        ])->save();

        // Yeniden abone olma ya da plan değişiminde eski token geçersizleşir.
        if (isset($purchase['linkedPurchaseToken'])) {
            Subscription::where('token_hash', hash('sha256', $purchase['linkedPurchaseToken']))
                ->update(['status' => Subscription::STATUS_EXPIRED]);
        }

        $paid = in_array($status, [Subscription::STATUS_ACTIVE, Subscription::STATUS_CANCELED], true);
        $pendingAck = ($purchase['acknowledgementState'] ?? '') === 'ACKNOWLEDGEMENT_STATE_PENDING';

        if ($paid && $pendingAck) {
            try {
                GooglePlay::acknowledge($package, $item['productId'], $token);
            } catch (RequestException|ConnectionException $e) {
                report($e);

                // Kayıt duruyor, acknowledged_at boş. Uygulama tekrar gönderir.
                return $this->error('acknowledge_failed', 'Satın alma onaylanamadı, tekrar denenecek.', 502);
            }
        }

        if ($paid && ! $subscription->acknowledged_at) {
            $subscription->update(['acknowledged_at' => now()]);
        }

        return response()->json([
            'data' => [
                'status' => $subscription->status,
                'expires_at' => $subscription->expires_at->toIso8601String(),
                'is_subscriber' => $viewer->isSubscriber(),
            ],
        ]);
    }

    private function status(string $state): string
    {
        return match ($state) {
            'SUBSCRIPTION_STATE_ACTIVE',
            'SUBSCRIPTION_STATE_IN_GRACE_PERIOD' => Subscription::STATUS_ACTIVE,
            'SUBSCRIPTION_STATE_CANCELED' => Subscription::STATUS_CANCELED,
            'SUBSCRIPTION_STATE_PENDING' => Subscription::STATUS_PENDING,
            default => Subscription::STATUS_EXPIRED,
        };
    }

    private function error(string $code, string $message, int $status): JsonResponse
    {
        return response()->json(['code' => $code, 'message' => $message], $status);
    }
}
