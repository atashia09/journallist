<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@journal.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'sam@example.com'],
            [
                'name' => 'Sam User',
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]
        );
    }
}
