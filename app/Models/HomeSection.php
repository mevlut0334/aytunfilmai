<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeSection extends Model
{
    use BelongsToApp;
    use HasTranslations;

    protected $fillable = [
        'app_id',
        'position',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(HomeSectionTranslation::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(HomeSectionItem::class)->orderBy('position');
    }
}
