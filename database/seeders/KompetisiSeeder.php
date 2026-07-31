<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kompetisi;

class KompetisiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_kompetensi' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL'],
            ['nama_kompetensi' => 'Teknik Komputer dan Jaringan', 'singkatan' => 'TKJ'],
            ['nama_kompetensi' => 'Multimedia', 'singkatan' => 'MM'],
        ];
        foreach ($data as $item) {
            Kompetisi::create($item);
        }
    }
}