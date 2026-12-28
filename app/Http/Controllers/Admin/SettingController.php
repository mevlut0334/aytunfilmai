<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'purchaseUrl' => Setting::get(Setting::PURCHASE_URL),
            'episodePrice' => Setting::getInt(Setting::EPISODE_PRICE),
            'adRewardPoints' => Setting::getInt(Setting::AD_REWARD_POINTS),
            'adCooldownSeconds' => Setting::getInt(Setting::AD_COOLDOWN_SECONDS),
            'adDailyLimit' => Setting::getInt(Setting::AD_DAILY_LIMIT),
            'newBadgeDays' => Setting::getInt(Setting::NEW_BADGE_DAYS),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'purchase_url' => ['nullable', 'string', 'max:2000', 'url:http,https'],
            'episode_price' => ['required', 'integer', 'between:1,10000'],
            'ad_reward_points' => ['required', 'integer', 'between:1,10000'],
            'ad_cooldown_seconds' => ['required', 'integer', 'between:0,3600'],
            'ad_daily_limit' => ['required', 'integer', 'between:0,1000'],
            // 0 girilirse etiket hiç gösterilmez.
            'new_badge_days' => ['required', 'integer', 'between:0,365'],
        ], [
            'purchase_url.max' => 'Satın alma linki en fazla 2000 karakter olabilir.',
            'purchase_url.url' => 'Satın alma linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'required' => ':attribute alanı zorunludur.',
            'integer' => ':attribute tam sayı olmalıdır.',
            'between' => ':attribute :min ile :max arasında olmalıdır.',
        ], [
            'episode_price' => 'Bölüm bedeli',
            'ad_reward_points' => 'Reklam başına puan',
            'ad_cooldown_seconds' => 'Reklamlar arası bekleme',
            'ad_daily_limit' => 'Günlük reklam tavanı',
            'new_badge_days' => '"Yeni eklendi" etiket süresi',
        ]);

        Setting::set(Setting::PURCHASE_URL, $data['purchase_url'] ?? null);

        foreach (array_keys(Setting::DEFAULTS) as $key) {
            Setting::set($key, (string) (int) $data[$key]);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Ayarlar kaydedildi.');
    }
}
