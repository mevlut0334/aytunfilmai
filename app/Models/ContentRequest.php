<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentRequest extends Model
{
    use BelongsToApp; // app_id global scope'u ve app() ilişkisi.

    public const STATUS_PROCESSING = 'processing'; // İşleniyor
    public const STATUS_COMPLETED = 'completed';   // Tamamlandı
    public const STATUS_CANCELLED = 'cancelled';   // İptal edildi

    // status bilerek fillable değil: yalnızca kod değiştirir.
    protected $fillable = [
        'app_id',
        'developer_id',
        'is_continuation',
        'series_id',
        'note',
        'episode_count',
    ];

    protected function casts(): array
    {
        return [
            'is_continuation' => 'boolean',
            'episode_count' => 'integer',
        ];
    }

    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class);
    }

    public function creditTransactions(): HasMany
    {
        return $this->hasMany(CreditTransaction::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ContentRequestImage::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PROCESSING => 'İşleniyor',
            self::STATUS_COMPLETED => 'Tamamlandı',
            self::STATUS_CANCELLED => 'İptal edildi',
            default => (string) $this->status,
        };
    }
}
