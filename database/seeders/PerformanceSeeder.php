<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;
use App\Models\Performance;

class PerformanceSeeder extends Seeder
{
    public function run(): void
    {
        $cabaret = Genre::where('name', 'Cabaret')->firstOrFail();
        $toneel = Genre::where('name', 'Toneel')->firstOrFail();
        $muziek = Genre::where('name', 'Muziektheater')->firstOrFail();
        $jeugd = Genre::where('name', 'Jeugdvoorstellingen')->firstOrFail();
        $dans = Genre::where('name', 'Dans')->firstOrFail();

        Performance::create([
            'genre_id' => $cabaret->id,
            'title' => 'De Grote Grap',
            'makers' => 'Jan Jansen',
            'description' => 'Een avond vol humor en verrassingen.',
            'duration_minutes' => 90,
            'minimum_age' => 12,
            'ticket_price_cents' => 1750,
        ]);

        Performance::create([
            'genre_id' => $cabaret->id,
            'title' => 'Een Avond Alleen',
            'makers' => 'Lisa Bakker',
            'description' => 'Een grappige voorstelling over het dagelijks leven.',
            'duration_minutes' => 75,
            'minimum_age' => 12,
            'ticket_price_cents' => 1500,
        ]);

        Performance::create([
            'genre_id' => $toneel->id,
            'title' => 'Het Laatste Bedrijf',
            'makers' => 'Theatergroep De Ster',
            'description' => 'Een spannend verhaal over familie.',
            'duration_minutes' => 110,
            'minimum_age' => 16,
            'ticket_price_cents' => 2200,
        ]);

        Performance::create([
            'genre_id' => $toneel->id,
            'title' => 'Onder de Trap',
            'makers' => 'Toneelgroep Haarlem',
            'description' => 'Een bijzondere voorstelling over geheimen.',
            'duration_minutes' => 95,
            'minimum_age' => null,
            'ticket_price_cents' => 1800,
        ]);

        Performance::create([
            'genre_id' => $muziek->id,
            'title' => 'Sterren in de Stad',
            'makers' => 'Muziektheater Noord',
            'description' => 'Een muzikaal verhaal over dromen.',
            'duration_minutes' => 100,
            'minimum_age' => null,
            'ticket_price_cents' => 2500,
        ]);

        Performance::create([
            'genre_id' => $muziek->id,
            'title' => 'De Tijdreiziger',
            'makers' => 'Theatermakers Plus',
            'description' => 'Een muzikale reis door de tijd.',
            'duration_minutes' => 85,
            'minimum_age' => 8,
            'ticket_price_cents' => 1950,
        ]);

        Performance::create([
            'genre_id' => $jeugd->id,
            'title' => 'De Kleine Prins',
            'makers' => 'Jeugdtheater Fantasie',
            'description' => 'Een magisch avontuur voor jong en oud.',
            'duration_minutes' => 60,
            'minimum_age' => null,
            'ticket_price_cents' => 1250,
        ]);

        Performance::create([
            'genre_id' => $jeugd->id,
            'title' => 'Avontuur in het Bos',
            'makers' => 'Theater Kabouter',
            'description' => 'Een vrolijk avontuur in een geheimzinnig bos.',
            'duration_minutes' => 55,
            'minimum_age' => 6,
            'ticket_price_cents' => 1000,
        ]);

        Performance::create([
            'genre_id' => $dans->id,
            'title' => 'Ritme van de Nacht',
            'makers' => 'Dansgroep Motion',
            'description' => 'Een moderne dansvoorstelling.',
            'duration_minutes' => 70,
            'minimum_age' => null,
            'ticket_price_cents' => 2000,
        ]);

        Performance::create([
            'genre_id' => $dans->id,
            'title' => 'Tussen Twee Werelden',
            'makers' => 'Danscollectief Balance',
            'description' => 'Een voorstelling over twee verschillende werelden.',
            'duration_minutes' => 80,
            'minimum_age' => 12,
            'ticket_price_cents' => 2100,
        ]);
    }
}