<?php

namespace Database\Seeders;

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
        $users = [
            [
                'name'              => 'Admin CafeSync',
                'username'          => 'admin',
                'email'             => 'admin@cafesync.test',
                'role'              => 'admin',
                'email_verified_at' => now(),
                'password'          => Hash::make('admin123'),
            ],
            [
                'name'              => 'Kasir 1',
                'username'          => 'kasir1',
                'email'             => 'kasir@cafesync.test',
                'role'              => 'kasir',
                'email_verified_at' => now(),
                'password'          => Hash::make('kasir123'),
            ],
            [
                'name'              => 'Pengguna Biasa',
                'username'          => 'user1',
                'email'             => 'user@cafesync.test',
                'role'              => 'user',
                'email_verified_at' => null,
                'password'          => Hash::make('user123'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']], // Cek berdasarkan email agar tidak error duplikat jika dijalankan ulang
                $user
            );
        }
    }
}