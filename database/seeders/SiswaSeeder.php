<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567801',
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567802',
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081234567803',
            ],
        ];

        foreach ($data as $item) {
            Siswa::create($item);
        }
    }
}

