<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeSectionItem extends Model
{
    protected $fillable = [
        'home_section_id',
        'series_id',
        'position',
    ];

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }
}
