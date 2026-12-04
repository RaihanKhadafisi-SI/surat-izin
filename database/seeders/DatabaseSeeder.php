<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'mahasiswa@contoh.test'],
            [
                'name' => 'Mahasiswa Contoh',
                'password' => 'password',
                'role' => 'mahasiswa',
                'nim' => '2330407001',
                'prodi' => 'Sistem Informasi',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@contoh.test'],
            [
                'name' => 'Admin Prodi',
                'password' => 'password',
                'role' => 'admin',
                'prodi' => 'Sistem Informasi',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pimpinan@contoh.test'],
            [
                'name' => 'Pimpinan Fakultas',
                'password' => 'password',
                'role' => 'pimpinan',
            ]
        );
    }
}