<?php

namespace Database\Factories;

use App\Models\Kompetensi;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class KompetensiFactory extends Factory
{
    protected $model = Kompetensi::class;

    public function definition(): array
    {
        $nama = [
            'Perakitan Komputer', 'Instalasi Sistem Operasi', 'Jaringan Dasar', 'Desain UI/UX',
            'Pengembangan Website', 'Administrasi Database', 'Maintenance Komputer',
            'Konfigurasi Router', 'Pembuatan Aplikasi Mobile', 'Pengelolaan Proyek TI',
            'Editing Multimedia', 'Perawatan Printer', 'Network Security', 'Cloud Computing',
        ];

        return [
            'siswa_id' => Siswa::inRandomOrder()->first()?->id,
            'nama_kompetensi' => $this->faker->randomElement($nama),
            'deskripsi' => $this->faker->optional()->sentence(random_int(8, 16)),
            'status' => $this->faker->randomElement([
                'belum', 'belum', 'proses', 'proses', 'tuntas', 'tuntas', 'tuntas',
            ]),
        ];
    }
}