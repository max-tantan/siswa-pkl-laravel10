<?php

namespace Database\Factories;

use App\Models\Perusahaan;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('id_ID');

        $jurusan = $faker->randomElement(['RPL', 'TKJ', 'MM', 'DKV', 'TBSM', 'DPIB']);
        $kelas = $faker->randomElement(['X', 'XI', 'XII']) . ' ' . $jurusan . ' ' . $faker->numberBetween(1, 3);

        $tanggalMulai = $faker->dateTimeBetween('-8 months', '-1 month');

        return [
            'nis' => $faker->unique()->numerify('########'),
            'nama' => $faker->name(),
            'kelas' => $kelas,
            'jurusan' => $jurusan,
            'perusahaan_id' => Perusahaan::inRandomOrder()->first()?->id,
            'tanggal_mulai' => $tanggalMulai->format('Y-m-d'),
            'tanggal_selesai' => (clone $tanggalMulai)->modify('+3 months')->format('Y-m-d'),
        ];
    }
}