<?php

namespace App\Http\Controllers;

use App\Models\Station;

class StationController extends Controller
{
    public function index()
    {
        $stations = Station::with('bikes')->get();

        // Готовим данные специально для карты
        $mapStations = $stations->map(function ($station) {
            return [
                'name' => $station->name,
                'code' => $station->code,
                'lat' => $station->lat,
                'lng' => $station->lng,
                // Берем значение из аксессора (он у нас называется available_bikes_count)
                'available_bikes_count' => $station->available_bikes_count,
            ];
        });

        return view('pages.stations', compact('stations', 'mapStations'));
    }
}
