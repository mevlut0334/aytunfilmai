<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SUPER_ADMIN_EMAIL');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (! $email || ! $password) {
            throw new RuntimeException('.env içinde SUPER_ADMIN_EMAIL ve SUPER_ADMIN_PASSWORD tanımlı olmalı.');
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = env('SUPER_ADMIN_NAME', 'Süper Admin');
        $user->password = $password;
        $user->role = User::ROLE_SUPER_ADMIN;
        $user->status = User::STATUS_APPROVED;
        $user->save();
    }
}
