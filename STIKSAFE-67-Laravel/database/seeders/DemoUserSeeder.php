<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'userstiksafe@gmail.com'],
            [
                'name' => 'userstiksafe',
                'password' => Hash::make('stiksafe.user'),
                'role' => 'user',
                'status' => 'active',
                'email_verified_at' => now(),
            ],
        );
    }
}
