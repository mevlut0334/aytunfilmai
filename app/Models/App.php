<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property \Illuminate\Support\Carbon|null $autonomous_cycle_started_at
 */
#[Fillable(['developer_id', 'name', 'slug'])]
class App extends Model
{
    public const CYCLE_DAYS = 7;          // Otonom döngünün uzunluğu
    public const MAX_WEEKLY_EPISODES = 70; // Haftalık bölüm üst sınırı

    // direct_publish ve autonomous alanları bilerek fillable değil.
    protected function casts(): array
    {
        return [
            'direct_publish' => 'boolean',
            'is_autonomous' => 'boolean',
            'autonomous_weekly_count' => 'integer',
            'autonomous_cycle_started_at' => 'date',
            'autonomous_remaining' => 'integer',
        ];
    }

    /**
     * Uygulamanın sahibi olan geliştirici.
     */
    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    /**
     * Bugünü döngünün 1. günü yapar ve sayacı haftalık sayıya kurar. Kaydetmez.
     */
    public function startAutonomousCycle(): void
    {
        $this->autonomous_cycle_started_at = today();
        $this->autonomous_remaining = $this->autonomous_weekly_count;
    }

    /**
     * Döngünün kaçıncı günü (1'den başlar). Döngü yoksa null.
     */
    public function autonomousCycleDay(): ?int
    {
        if ($this->autonomous_cycle_started_at === null) {
            return null;
        }

        return (int) $this->autonomous_cycle_started_at->diffInDays(today()) + 1;
    }

    /**
     * 7 gün doldu mu?
     */
    public function isAutonomousCycleExpired(): bool
    {
        return $this->autonomousCycleDay() > self::CYCLE_DAYS;
    }
}
