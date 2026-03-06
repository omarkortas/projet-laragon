<?php

namespace Database\Factories;

use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

class FilmFactory extends Factory
{
    protected $model = Film::class;

    public function definition()
    {
        return [
            'titre' => $this->faker->sentence(2, true),
            'anneesortie' => $this->faker->year,
            'description' => $this->faker->paragraph(),
            'duree' => $this->faker->numberBetween(45, 200),
        ];
    }
}