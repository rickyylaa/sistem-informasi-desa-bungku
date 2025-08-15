<?php

namespace Database\Seeders;

use App\Models\Kades;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KadesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kades::create([
            'user_id' => 2,
            'nip' => '111111111111111111',
            'nama' => 'Kades',
            'no_hp' => '812345678902',
            'tempat_lahir' => 'Jambi',
            'tanggal_lahir' => '2024-07-05',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'jabatan' => 'Kades',
            'foto' => 'avatars/avatar-02.png',
            'alamat' => 'Jambi'
        ]);
    }
}
