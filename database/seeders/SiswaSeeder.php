<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nis' => '2024001',
                'nama' => 'Ahmad Fauzi',
                'kelas' => 'XI RPL 1',
                'tanggal_mulai_pkl' => '2026-01-05',
                'tanggal_selesai_pkl' => '2026-06-05',
                'perusahaan_id' => 1,
            ],
            [
                'nis' => '2024002',
                'nama' => 'Siti Nurhaliza',
                'kelas' => 'XI RPL 2',
                'tanggal_mulai_pkl' => '2026-01-05',
                'tanggal_selesai_pkl' => '2026-06-05',
                'perusahaan_id' => 2,
            ],
        ];
        foreach ($data as $item) {
            Siswa::create($item);
        }
    }
}