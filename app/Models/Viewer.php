<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Viewer extends Authenticatable
{
    use BelongsToApp, HasApiTokens;

    // email ve password bilerek fillable değil, yalnızca kayıt işleminde tek tek atanır.
    protected $fillable = [
        'device_id',
        'language_id',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    public function pointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class);
    }

    // Bakiye ayrı bir sütun değil, hareketlerin toplamıdır.
    public function pointBalance(): int
    {
        return (int) $this->pointTransactions()->sum('amount');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function isSubscriber(): bool
    {
        return $this->subscriptions()->active()->exists();
    }

    public function isGuest(): bool
    {
        return $this->email === null;
    }
}
