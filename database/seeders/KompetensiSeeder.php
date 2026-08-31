<?php

namespace Database\Seeders;

use App\Models\Kompetensi;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class KompetensiSeeder extends Seeder
{
    private const DAFTAR = [
        'pplg' => [
            'Pemrograman Dasar',
            'Basis Data',
            'Pengembangan Web',
            'Pemrograman Berorientasi Objek',
            'Pengembangan Aplikasi Mobile',
        ],
        'hotel' => [
            'Housekeeping',
            'Front Office',
            'Food & Beverage Service',
            'Laundry',
            'Room Maintenance',
        ],
        'akuntansi' => [
            'Dasar-Dasar Akuntansi',
            'Pengelolaan Kas',
            'Penggajian & Pajak',
            'Pembukuan Sederhana',
            'Penyusunan Laporan Keuangan',
        ],
        'softskill' => [
            'Komunikasi',
            'Kerja Sama Tim',
            'Manajemen Waktu',
            'Etika Profesi',
            'Problem Solving',
        ],
    ];

    public function run(): void
    {
        foreach (self::DAFTAR as $kategori => $items) {
            foreach ($items as $nama) {
                Kompetensi::updateOrCreate(
                    ['nama_kompetensi' => $nama],
                    ['kategori' => $kategori],
                );
            }
        }

        $kompetensiIds = Kompetensi::pluck('id')->all();

        Siswa::with('kompetensi')->each(function (Siswa $siswa) use ($kompetensiIds) {
            $pilihan = fake()->randomElements($kompetensiIds, fake()->numberBetween(2, 5));

            $siswa->kompetensi()->sync($pilihan);
        });
    }
}