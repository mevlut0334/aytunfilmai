<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // Geliştirici panelindeki "Bölüm satın al" butonunun gittiği adres.
    public const PURCHASE_URL = 'purchase_url';

    // Puan ve reklam ayarları, tüm uygulamalar için ortaktır.
    public const EPISODE_PRICE = 'episode_price';
    public const AD_REWARD_POINTS = 'ad_reward_points';
    public const AD_COOLDOWN_SECONDS = 'ad_cooldown_seconds';
    public const AD_DAILY_LIMIT = 'ad_daily_limit';

    // "Yeni eklendi" etiketinin kaç gün görüneceği.
    public const NEW_BADGE_DAYS = 'new_badge_days';

    // Ayar henüz kaydedilmediyse kullanılan değerler.
    public const DEFAULTS = [
        self::EPISODE_PRICE => 100,
        self::AD_REWARD_POINTS => 50,
        self::AD_COOLDOWN_SECONDS => 60,
        self::AD_DAILY_LIMIT => 60,
        self::NEW_BADGE_DAYS => 7,
    ];

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function getInt(string $key): int
    {
        return (int) static::get($key, (string) (self::DEFAULTS[$key] ?? 0));
    }
}
