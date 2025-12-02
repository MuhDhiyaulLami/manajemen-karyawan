<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([  // Ubah 'user' menjadi 'users'
            [
                'name' => 'admin',  // Ubah 'nama' menjadi 'name'
                'email' => 'admin@gmail.com',
                'role' => 'admin',
                'password' => Hash::make('12345678'),
                'tanggal_masuk' => '2021-05-10',
                'gaji' => 7000000,
                'alamat' => 'Jakarta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'karyawan',  // Ubah 'nama' menjadi 'name'
                'email' => 'karyawan@gmail.com',
                'role' => 'karyawan',
                'password' => Hash::make('12345678'),
                'tanggal_masuk' => '2022-01-15',
                'gaji' => 6500000,
                'alamat' => 'Bandung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}