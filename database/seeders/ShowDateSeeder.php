<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Performance;

class ShowDateSeeder extends Seeder
{
    public function run(): void
    {
        $performances = Performance::all();

        foreach ($performances as $performance) {
            $performance->showDates()->createMany([
                [
                    'date' => '2027-01-15',
                    'start_time' => '20:00',
                    'sold_out' => false,
                ],
                [
                    'date' => '2027-01-22',
                    'start_time' => '20:00',
                    'sold_out' => false,
                ],
            ]);
        }
    }
}