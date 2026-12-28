<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use Illuminate\Database\Eloquent\Model;

class AppStoreCredential extends Model
{
    use BelongsToApp;

    protected $fillable = [
        'app_id',
        'android_package_name',
        'ios_bundle_id',
        'ios_issuer_id',
        'ios_key_id',
        'ios_private_key',
    ];

    protected $hidden = [
        'ios_private_key',
    ];

    protected function casts(): array
    {
        return [
            // Veritabanında APP_KEY ile şifreli durur.
            'ios_private_key' => 'encrypted',
        ];
    }
}
