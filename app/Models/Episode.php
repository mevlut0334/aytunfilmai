<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Episode extends Model
{
    use BelongsToApp;
    use HasTranslations;

    public const APPROVAL_PENDING = 'pending';   // Onay bekliyor
    public const APPROVAL_REVISION = 'revision'; // Revizyon istendi
    public const APPROVAL_APPROVED = 'approved'; // Onaylandı

    // is_published, is_premium, published_at, content_request_id ve approval_status bilerek fillable değil.
    protected $fillable = [
        'app_id',
        'season_id',
        'number',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_premium' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function contentRequest(): BelongsTo
    {
        return $this->belongsTo(ContentRequest::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(EpisodeTranslation::class);
    }

    public function videos(): HasMany
    {
        return $this->hasMany(EpisodeVideo::class);
    }
}
