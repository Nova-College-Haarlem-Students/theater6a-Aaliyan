<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        Genre::create([
            'name' => 'Cabaret',
            'description' => 'Humoristische voorstellingen en stand-up comedy.'
        ]);

        Genre::create([
            'name' => 'Toneel',
            'description' => 'Theatervoorstellingen met verhalen en acteurs.'
        ]);

        Genre::create([
            'name' => 'Muziektheater',
            'description' => 'Voorstellingen waarin muziek en theater samenkomen.'
        ]);

        Genre::create([
            'name' => 'Jeugdvoorstellingen',
            'description' => 'Leuke theatervoorstellingen voor kinderen.'
        ]);

        Genre::create([
            'name' => 'Dans',
            'description' => 'Voorstellingen waarin dans centraal staat.'
        ]);
    }
}