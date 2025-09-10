<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh user admin
        User::create([
            'name' => 'Luthvy Ilhamdi',
            'username' => '13072001', // bisa pakai NIK
            'email' => 'luthvyilhamdi01@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Contoh user biasa
        User::create([
            'name' => 'Muhammad Rasyid',
            'username' => '13072000', // samakan dengan nik karyawan
            'email' => 'rasyid@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}
