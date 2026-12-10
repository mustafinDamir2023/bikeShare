<?php

namespace Database\Seeders;

use App\Models\Tariff;
use Illuminate\Database\Seeder;

class TariffSeeder extends Seeder
{
    public function run(): void
    {
        $tariffs = [
            ['bike_kind' => 'city',     'unlock_fee' => 50,  'per_minute' => 3.00, 'free_minutes' => 5],
            ['bike_kind' => 'mountain', 'unlock_fee' => 70,  'per_minute' => 4.50, 'free_minutes' => 0],
            ['bike_kind' => 'electric', 'unlock_fee' => 100, 'per_minute' => 6.00, 'free_minutes' => 3],
            ['bike_kind' => 'cargo',    'unlock_fee' => 150, 'per_minute' => 8.00, 'free_minutes' => 0],
        ];

        foreach ($tariffs as $tariff) {
            Tariff::create($tariff);
        }
    }
}
