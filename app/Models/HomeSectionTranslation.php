<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSectionTranslation extends Model
{
    protected $fillable = [
        'home_section_id',
        'language_id',
        'title',
    ];
}
