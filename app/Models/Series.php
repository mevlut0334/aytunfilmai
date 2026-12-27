<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Series extends Model
{
    use BelongsToApp;
    use HasTranslations;

    protected $fillable = [
        'app_id',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(SeriesTranslation::class);
    }

    public function seasons(): HasMany
    {
        return $this->hasMany(Season::class)->orderBy('number');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Yalnızca en az bir yayında bölümü olan diziler.
     */
    public function scopePublished(Builder $query): void
    {
        $query->whereHas('seasons.episodes', fn (Builder $episodes) => $episodes->where('is_published', true));
    }
}
