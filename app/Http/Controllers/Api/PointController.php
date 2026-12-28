<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppAdSetting;
use App\Models\PointTransaction;
use App\Models\Setting;
use App\Models\Viewer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PointController extends Controller
{
    /**
     * İzleyicinin puan bakiyesi, abonelik durumu, reklam hakkı ve reklam kimlikleri.
     */
    public function index(Request $request): JsonResponse
    {
        $viewer = $request->user();

        // Ayar hiç girilmemiş olabilir; her platform ayrı ayrı null dönebilir.
        $adSetting = AppAdSetting::where('app_id', $viewer->app_id)->first();

        return response()->json([
            'data' => [
                'balance' => $viewer->pointBalance(),
                'is_subscriber' => $viewer->isSubscriber(),
                'episode_price' => Setting::getInt(Setting::EPISODE_PRICE),
                'ad_reward_points' => Setting::getInt(Setting::AD_REWARD_POINTS),
                'ads_remaining_today' => $this->adsRemainingToday($viewer),
                'next_ad_in_seconds' => $this->secondsUntilNextAd($viewer),
                'rewarded_unit_ids' => [
                    'android' => $adSetting?->android_rewarded_unit_id,
                    'ios' => $adSetting?->ios_rewarded_unit_id,
                ],
                'ssv_user_id' => (string) $viewer->id,
            ],
        ]);
    }

    // Gün, uygulama saat dilimine (Europe/Istanbul) göre gece yarısı başlar.
    private function adsRemainingToday(Viewer $viewer): int
    {
        $watched = $viewer->pointTransactions()
            ->where('type', PointTransaction::TYPE_AD)
            ->where('created_at', '>=', now()->startOfDay())
            ->count();

        return max(0, Setting::getInt(Setting::AD_DAILY_LIMIT) - $watched);
    }

    private function secondsUntilNextAd(Viewer $viewer): int
    {
        $last = $viewer->pointTransactions()
            ->where('type', PointTransaction::TYPE_AD)
            ->latest()
            ->first();

        if (! $last) {
            return 0;
        }

        $availableAt = $last->created_at->getTimestamp() + Setting::getInt(Setting::AD_COOLDOWN_SECONDS);

        return max(0, $availableAt - now()->getTimestamp());
    }
}
