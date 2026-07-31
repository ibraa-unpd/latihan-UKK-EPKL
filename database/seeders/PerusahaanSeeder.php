<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Perusahaan;   // ← tambahkan baris ini

class PerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // ...
        ];
        foreach ($data as $item) {
            Perusahaan:create($item);
        }
    }
}
