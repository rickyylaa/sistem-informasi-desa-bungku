<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make(1),
            'role' => 'admin'
        ]);

        User::create([
            'username' => 'kades',
            'password' => Hash::make(1),
            'role' => 'kades'
        ]);

        User::create([
            'username' => 'zudiah',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'usniah',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'sibro',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'ruyah',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'rohani',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'maznah',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'abdullah',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'adnin',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'homsia',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);

        User::create([
            'username' => 'siti',
            'password' => Hash::make(1),
            'role' => 'penduduk',
        ]);
    }
}
