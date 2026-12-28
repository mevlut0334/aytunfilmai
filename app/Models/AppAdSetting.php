<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use Illuminate\Database\Eloquent\Model;

class AppAdSetting extends Model
{
    use BelongsToApp;

    protected $fillable = [
        'app_id',
        'android_rewarded_unit_id',
        'ios_rewarded_unit_id',
    ];
}
