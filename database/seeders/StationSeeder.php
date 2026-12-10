<?php

namespace Database\Seeders;

use App\Models\Station;
use Illuminate\Database\Seeder;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        $stations = [
            ['code' => 'ST001', 'name' => 'Парк Горького',           'lat' => 55.731000, 'lng' => 37.600000, 'capacity' => 20],
            ['code' => 'ST002', 'name' => 'Метро Парк Культуры',     'lat' => 55.733500, 'lng' => 37.597000, 'capacity' => 15],
            ['code' => 'ST003', 'name' => 'Крымский мост',           'lat' => 55.730500, 'lng' => 37.605000, 'capacity' => 10],
            ['code' => 'ST004', 'name' => 'Нескучный сад',           'lat' => 55.720000, 'lng' => 37.595000, 'capacity' => 25],
        ];

        foreach ($stations as $station) {
            Station::create($station);
        }
    }
}
