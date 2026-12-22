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

    protected $fillable = [
        'app_id',
        'season_id',
        'number',
    ];

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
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
