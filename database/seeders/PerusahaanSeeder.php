<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Perusahaan::factory()->count(20)->create();
    }
}