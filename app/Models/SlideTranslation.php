<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlideTranslation extends Model
{
    protected $fillable = [
        'slide_id',
        'language_id',
        'image_url',
    ];
}
