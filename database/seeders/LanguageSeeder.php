<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        Language::firstOrCreate(
            ['code' => 'tr'],
            [
                'name' => 'Türkçe',
                'is_active' => true,
                'is_default' => true,
            ]
        );
    }
}
