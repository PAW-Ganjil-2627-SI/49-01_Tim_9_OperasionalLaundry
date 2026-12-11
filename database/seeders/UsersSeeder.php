<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'founder@laundry.com'],
            [
                'name'        => 'Founder Platform',
                'password'    => Hash::make('founder123'),
                'role'        => 'founder',
                'nama_outlet' => null,
            ]
        );
    }
}