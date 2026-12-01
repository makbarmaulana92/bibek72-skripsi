<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@restoran.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@restoran.com'],
            [
                'name' => 'Kasir Utama',
                'password' => Hash::make('password'),
                'role' => UserRole::Kasir,
            ]
        );

        User::updateOrCreate(
            ['email' => 'dapur@restoran.com'],
            [
                'name' => 'Petugas Dapur',
                'password' => Hash::make('password'),
                'role' => UserRole::Dapur,
            ]
        );
    }
}
