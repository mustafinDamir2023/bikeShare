<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\Ride;
use App\Models\Station;
use App\Models\Tariff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminController extends Controller
{
    // Дашборд
    public function dashboard()
    {
        $stats = [
            'users_count' => User::count(),
            'stations_count' => Station::count(),
            'bikes_count' => Bike::count(),
            'active_rides_count' => Ride::where('status', 'active')->count(),
        ];

        return view('pages.admin.dashboard', compact('stats'));
    }

    //  Станции
    public function stations()
    {
        $stations = Station::withCount('bikes')->get();

        return view('pages.admin.stations.index', compact('stations'));
    }

    public function createStation()
    {
        return view('pages.admin.stations.create');
    }

    public function storeStation(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:stations,code|max:10',
            'capacity' => 'required|integer|min:1',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'status' => 'required|in:active,closed',
        ]);

        Station::create($data);
        Cache::forget('stations_map_data');

        return redirect()->route('admin.stations')->with('success', 'Станция успешно добавлена!');
    }

    // Велосипеды

    public function bikes()
    {
        $bikes = Bike::with('station')->latest()->get();

        return view('pages.admin.bikes.index', compact('bikes'));
    }

    public function createBike()
    {
        $stations = Station::all();

        return view('pages.admin.bikes.create', compact('stations'));
    }

    public function storeBike(Request $request)
    {
        $data = $request->validate([
            'serial' => 'required|string|unique:bikes,serial|max:20',
            'kind' => 'required|string',
            'station_id' => 'required|exists:stations,id',
            'status' => 'required|in:available,in_ride,maintenance',
        ]);

        Bike::create($data);
        Cache::forget('stations_map_data');

        return redirect()->route('admin.bikes')->with('success', 'Велосипед успешно добавлен!');
    }

    // Пользователи

    public function users()
    {
        $users = User::with('role', 'wallet')->latest()->get();

        return view('pages.admin.users.index', compact('users'));
    }

    // Тарифы

    public function tariffs()
    {
        $tariffs = Tariff::all();

        return view('pages.admin.tariffs.index', compact('tariffs'));
    }

    // Форма редактирования тарифа
    public function editTariff(Tariff $tariff)
    {
        return view('pages.admin.tariffs.edit', compact('tariff'));
    }

    // Обновление тарифа
    public function updateTariff(Request $request, Tariff $tariff)
    {
        $data = $request->validate([
            'bike_kind' => 'required|string|max:50',
            'unlock_fee' => 'required|numeric|min:0',
            'per_minute' => 'required|numeric|min:0',
            'free_minutes' => 'required|integer|min:0',
        ]);

        $tariff->update($data);

        return redirect()->route('admin.tariffs')->with('success', 'Тариф успешно обновлен!');
    }

    // Блокировка/разблокировка пользователя
    public function toggleUserStatus(User $user)
    {
        // Меняем статус на противоположный
        $newStatus = $user->status === 'active' ? 'blocked' : 'active';
        $user->update(['status' => $newStatus]);

        $message = $newStatus === 'blocked' ? 'Пользователь заблокирован.' : 'Пользователь разблокирован.';

        return back()->with('success', $message);
    }
}
