<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PerusahaanFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('id_ID');

        return [
            'nama_perusahaan' => $faker->company(),
            'alamat' => $faker->address(),
            'no_telepon' => $faker->phoneNumber(),
            'email' => $faker->unique()->safeEmail(),
            'pembimbing' => $faker->name(),
        ];
    }
}