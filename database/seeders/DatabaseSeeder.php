<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'pelanggan@laundry.com'],
            [
                'name'     => 'Pelanggan Asrama',
                'password' => Hash::make('pelanggan123'),
                'role'     => 'pelanggan',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@laundry.com'],
            [
                'name'     => 'Admin Laundry',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );
    }
}