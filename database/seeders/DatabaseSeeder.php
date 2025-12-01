<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama'      => 'Bramantyo',
            'email'     => 'bramsmile17@gmail.com',
            'jabatan'   => 'Admin',
            'password'  => Hash::make('Wnbrmm17'),
            'is_tugas'  => false,
        ]);
        
        User::create([
            'nama'      => 'Tono',
            'email'     => 'tono@gmail.com',
            'jabatan'   => 'Karyawan',
            'password'  => Hash::make('Karyawan123'),
            'is_tugas'  => false,
        ]);

        User::create([
            'nama'      => 'Tini',
            'email'     => 'tini@gmail.com',
            'jabatan'   => 'Karyawan',
            'password'  => Hash::make('Karyawan123'),
            'is_tugas'  => false,
        ]);

    }
}
