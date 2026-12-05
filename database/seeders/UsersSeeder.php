<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email'    => 'owner@laundry.com',
                'name'     => 'Owner Laundry',
                'password' => Hash::make('owner123'),
                'role'     => 'owner',
            ],
            [
                'email'    => 'modul_a@laundry.com',
                'name'     => 'Admin modul_a',
                'password' => Hash::make('modul_a123'),
                'role'     => 'modul_a',
            ],
            [
                'email'    => 'modul_b@laundry.com',
                'name'     => 'Admin modul_b',
                'password' => Hash::make('modul_b123'),
                'role'     => 'modul_b',
            ],
            [
                'email'    => 'modul_c@laundry.com',
                'name'     => 'Admin modul_c',
                'password' => Hash::make('modul_c123'),
                'role'     => 'modul_c',
            ],
            [
                'email'    => 'modul_d@laundry.com',
                'name'     => 'Admin modul_d',
                'password' => Hash::make('modul_d123'),
                'role'     => 'modul_d',
            ],
            [
                'email'    => 'pelanggan@laundry.com',
                'name'     => 'Pelanggan',
                'password' => Hash::make('pelanggan123'),
                'role'     => 'pelanggan',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name'     => $user['name'],
                    'password' => $user['password'],
                    'role'     => $user['role'],
                ]
            );
        }
    }
}