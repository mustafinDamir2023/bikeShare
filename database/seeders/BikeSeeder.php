<?php

namespace Database\Seeders;

use App\Models\Bike;
use App\Models\Station;
use Illuminate\Database\Seeder;

class BikeSeeder extends Seeder
{
    public function run(): void
    {
        $stations = Station::all();
        $kinds = ['city', 'mountain', 'electric', 'cargo'];

        for ($i = 1; $i <= 15; $i++) {
            Bike::create([
                'serial' => 'BIKE-'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'kind' => $kinds[array_rand($kinds)],
                'station_id' => $stations->random()->id,
                'status' => 'available',
                'battery_pct' => rand(20, 100),
                'mileage_km' => rand(0, 5000) / 10,
            ]);
        }
    }
}
