<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Perusahaan>
 */
class PerusahaanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_perusahaan' => $this->faker->company(),
            'bidang_usaha' => $this->faker->randomElement([
                'Teknologi Informasi',
                'Manufaktur',
                'Perdagangan',
                'Jasa Konsultasi',
                'Otomotif',
            ]),
            'alamat' => $this->faker->address(),
            'nama_pembimbing_industri' => $this->faker->name(),
        ];
    }
}