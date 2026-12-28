<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    use BelongsToApp;

    public const PLATFORM_ANDROID = 'android';

    public const PLATFORM_IOS = 'ios';

    public const STATUS_ACTIVE = 'active';

    // İptal edilmiş ama ödenen süre henüz bitmemiş.
    public const STATUS_CANCELED = 'canceled';

    // Ödeme beklemede; premium açmaz.
    public const STATUS_PENDING = 'pending';

    public const STATUS_EXPIRED = 'expired';

    // İade edilmiş ya da mağaza tarafından geri alınmış.
    public const STATUS_REVOKED = 'revoked';

    protected $fillable = [
        'viewer_id',
        'platform',
        'product_id',
        'purchase_token',
        'status',
        'expires_at',
        'auto_renewing',
        'verified_at',
        'acknowledged_at',
    ];

    protected $hidden = [
        'purchase_token',
        'token_hash',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'auto_renewing' => 'boolean',
            'verified_at' => 'datetime',
            'acknowledged_at' => 'datetime',
        ];
    }

    // Token yazılırken benzersizlik özeti de birlikte yazılır.
    protected function purchaseToken(): Attribute
    {
        return Attribute::set(fn (string $value) => [
            'purchase_token' => $value,
            'token_hash' => hash('sha256', $value),
        ]);
    }

    // Premium hakkı veren abonelikler.
    public function scopeActive(Builder $query): void
    {
        $query->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_CANCELED])
            ->where('expires_at', '>', now());
    }

    public function viewer(): BelongsTo
    {
        return $this->belongsTo(Viewer::class);
    }
}
