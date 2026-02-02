<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'jovan@gmail.com'], // cek dulu kalau sudah ada, tidak dobel
            [
                'name' => 'admin',
                'email' => 'jovan@gmail.com',
                'password' => Hash::make('efaefa12'), // ganti sesuai kebutuhan
                'role' => 'admin', // pastikan field role ada di tabel users
            ]
        );
    }
}
