<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Film;
use App\Models\Categorie;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
public function run()
{
    Categorie::factory()
        ->has(Film::factory()->count(4))
        ->count(6)
        ->create();
}
}
