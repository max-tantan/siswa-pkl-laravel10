<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KompetensiSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = \App\Models\Siswa::all();

        $siswa->each(fn ($item) => \App\Models\Kompetensi::factory()->count(3)->create([
            'siswa_id' => $item->id,
        ]));
    }
}