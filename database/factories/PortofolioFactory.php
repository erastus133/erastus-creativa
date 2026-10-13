<?php

namespace Database\Factories;

use App\Models\Portofolio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Portofolio>
 */
class PortofolioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'kategori' => fake()->randomElement(Portofolio::KATEGORI),
            'deskripsi' => fake()->paragraph(),
            'gambar' => 'portofolio/'.fake()->uuid().'.jpg',
            'klien' => fake()->company(),
            'tahun' => fake()->numberBetween(2020, (int) date('Y')),
        ];
    }
}
