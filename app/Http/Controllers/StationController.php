<?php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Support\Facades\Cache;

class StationController extends Controller
{
    public function index()
    {
        // Кэшируем ТОЛЬКО данные для карты (это простой массив, он не сломается)
        $mapStations = Cache::remember('stations_map_data', 300, function () {
            return Station::with('bikes')->get()->map(function ($station) {
                return [
                    'name' => $station->name,
                    'code' => $station->code,
                    'lat' => (float) $station->lat,
                    'lng' => (float) $station->lng,
                    'available_bikes_count' => $station->available_bikes_count,
                ];
            })->toArray();
        });

        // А станции для вывода на странице всегда достаем из БД (это быстро)
        // (Кэшировать именно Eloquent-модели с их связями — это боль)
        $stations = Station::with('bikes')->get();

        return view('pages.stations', compact('stations', 'mapStations'));
    }
}
