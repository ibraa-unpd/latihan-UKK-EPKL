<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// 1. Pastikan mengimport model Kompetensi di sini
use App\Models\Kompetensi; 

class KompetensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 2. Memasukkan data contoh ke tabel kompetensis
        Kompetensi::create([
            'nama_kompetensi' => 'Rekayasa Perangkat Lunak',
            'singkatan' => 'RPL'
        ]);

        Kompetensi::create([
            'nama_kompetensi' => 'Teknik Komputer dan Jaringan',
            'singkatan' => 'TKJ'
        ]);

        Kompetensi::create([
            'nama_kompetensi' => 'Akuntansi',
            'singkatan' => 'AK'
        ]);
    }
}
