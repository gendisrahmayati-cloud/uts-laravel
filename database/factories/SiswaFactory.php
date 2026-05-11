<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Siswa>
 */
class SiswaFactory extends Factory
{
    public function definition(): array
{
    return [
        'nama_siswa' => fake()->name(),
        'kelas' => fake()->randomElement(['1A','2A','3A','4A','5A','6A']),
        'ekstrakurikuler' => fake()->randomElement([
            'Pramuka',
            'Kesenian',
            'Olahraga'
        ]),
        'hari_latihan' => fake()->randomElement([
            'Senin',
            'Rabu',
            'Jumat'
        ]),
        'status_keaktifan' => fake()->randomElement([
            'Aktif',
            'Tidak Aktif'
        ]),
    ];
}
}
