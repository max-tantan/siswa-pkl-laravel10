<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KompetensiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_kompetensi' => $this->faker->unique()->randomElement([
                'Pemrograman Dasar', 'Basis Data', 'Pengembangan Web', 'Pemrograman Berorientasi Objek', 'Pengembangan Aplikasi Mobile',
            ]),
            'kategori' => 'pplg',
        ];
    }
}