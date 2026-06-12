<?php

namespace Database\Seeders; // INI HARUS ADA DAN BENAR!

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Mahasiswa FT',
            'email' => 'mhs@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'mahasiswa'
        ]);
    }
}