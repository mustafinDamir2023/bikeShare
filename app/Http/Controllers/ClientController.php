<?php

namespace App\Http\Controllers;

use App\Jobs\SendRideReceipt;
use App\Jobs\SendRideSms;
use App\Models\Bike;
use App\Models\Ride;
use App\Models\Tariff;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ClientController extends Controller
{
    // Страница "Мои поездки"
    public function rides()
    {
        /** @var User $user */
        $user = Auth::user();

        $rides = $user->rides()
            ->with(['startStation', 'endStation', 'bike'])
            ->latest('started_at')
            ->get();

        return view('pages.rides', compact('rides'));
    }

    // Страница "Кошелёк"
    public function wallet()
    {
        /** @var User $user */
        $user = Auth::user();
        $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);

        // Получаем историю транзакций
        $transactions = $wallet->transactions()->latest()->get();

        return view('pages.wallet', compact('wallet', 'transactions'));
    }

    // Пополнение кошелька
    public function topUpWallet()
    {
        /** @var User $user */
        $user = Auth::user();
        $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);

        $amount = 500;

        // 1. Увеличиваем баланс
        $wallet->increment('balance', $amount);
        $wallet->refresh(); // Обновляем модель, чтобы получить новый баланс

        // 2. Создаем транзакцию с учетом всех полей из миграции
        Transaction::create([
            'wallet_id' => $wallet->id,
            'kind' => 'topup', // 👈 Используем kind вместо type
            'amount' => $amount,
            'balance_after' => $wallet->balance, // 👈 Обязательное поле!
            'description' => 'Пополнение через сайт',
        ]);

        return redirect()->route('wallet.index')->with('success', "Кошелек успешно пополнен на {$amount} ₽!");
    }

    // Страница "Создать заявку на поломку"
    public function createMaintenanceRequest()
    {
        $bikes = Bike::all();

        return view('pages.maintenance-requests.create', compact('bikes'));
    }

    // Сохранение заявки
    public function storeMaintenanceRequest(Request $request)
    {
        $data = $request->validate([
            'bike_id' => 'required|exists:bikes,id',
            'kind' => 'required|in:routine,repair,battery,flat_tire', // 👈 Валидация типа
            'description' => 'required|string|max:1000',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->reportedMaintenanceRequests()->create([
            'bike_id' => $data['bike_id'],
            'kind' => $data['kind'], // 👈 Передаем тип
            'description' => $data['description'],
            'status' => 'open', // 👈 Меняем на 'open'
            'priority' => 'normal', // Можно передать по умолчанию
        ]);

        return redirect()->route('rides.index')->with('success', 'Заявка на ремонт успешно создана!');
    }

    // Аренда велосипеда
    public function rentBike(Bike $bike)
    {
        /** @var User $user */
        $user = Auth::user();
        $wallet = $user->wallet;

        // 1. Проверяем, свободен ли велосипед
        if ($bike->status !== 'available') {
            return back()->with('error', 'Этот велосипед уже арендован или на ремонте.');
        }

        // 2. Проверяем баланс
        if (! $wallet || $wallet->balance < 100) {
            return back()->with('error', 'Недостаточно средств. Минимальный баланс для старта — 100 ₽.');
        }

        // 3. Ищем активный тариф (берем первый попавшийся)
        $tariff = Tariff::where('is_active', true)->first();
        if (! $tariff) {
            return back()->with('error', 'В системе нет активных тарифов.');
        }

        // 4. Создаем поездку
        Ride::create([
            'code' => 'R-'.strtoupper(substr(uniqid(), -6)),
            'user_id' => $user->id,
            'bike_id' => $bike->id,
            'tariff_id' => $tariff->id,
            'start_station_id' => $bike->station_id, // Старт там, где стоит велосипед
            'status' => 'active',
            'started_at' => now(),
        ]);

        // 5. Меняем статус велосипеда на "в поездке"
        $bike->update(['status' => 'in_ride']);
        Cache::forget('stations_map_data');

        return redirect()->route('rides.index')->with('success', 'Велосипед арендован! Удачной поездки.');
    }

    // Завершение поездки
    public function completeRide(Ride $ride)
    {
        /** @var User $user */
        $user = Auth::user();

        // 1. Проверяем, что это поездка этого клиента и она еще активна
        if ($ride->user_id !== $user->id || $ride->status !== 'active') {
            return back()->with('error', 'Эту поездку нельзя завершить.');
        }

        $tariff = $ride->tariff;
        if (! $tariff) {
            return back()->with('error', 'Тариф для поездки не найден.');
        }

        // 2. Считаем время и стоимость
        $now = now();
        $minutes = $ride->started_at->diffInMinutes($now); // сколько минут прошло

        // Если поездка была меньше free_minutes (например, 5 минут), платим только за разблокировку
        if ($minutes <= $tariff->free_minutes) {
            $cost = $tariff->unlock_fee;
        } else {
            // (Минуты - бесплатные минуты) * цена в минуту + плата за разблокировку
            $cost = $tariff->unlock_fee + (($minutes - $tariff->free_minutes) * $tariff->per_minute);
        }

        // 3. Списываем деньги с кошелька
        $wallet = $user->wallet;
        $wallet->decrement('balance', $cost);
        $wallet->refresh(); // Обновляем модель, чтобы получить актуальный баланс после списания

        // Записываем списание в историю транзакций
        Transaction::create([
            'wallet_id' => $wallet->id,
            'kind' => 'ride_charge', // Тип: оплата поездки (согласно вашей миграции)
            'amount' => -$cost,      // Минусовая сумма, так как это списание
            'balance_after' => $wallet->balance, // Баланс после списания
            'ref_type' => 'ride',    // Ссылка на поездку
            'ref_id' => $ride->id,
            'description' => 'Оплата поездки '.$ride->code,
        ]);

        // 4. Обновляем данные поездки
        $ride->update([
            'status' => 'finished',
            'finished_at' => $now,
            'minutes' => $minutes,
            'amount' => $cost,
        ]);

        // 5. Возвращаем велосипед на станцию (меняем статус на available)
        // Возвращаем на ту же станцию, откуда начали (или можно дать выбрать другую)
        $bike = $ride->bike;
        $bike->update([
            'status' => 'available',
            'station_id' => $ride->start_station_id,
        ]);

        SendRideReceipt::dispatch($ride);
        SendRideSms::dispatch($ride);
        Cache::forget('stations_map_data');

        return redirect()->route('rides.index')->with('success', 'Поездка завершена! Списано: '.number_format($cost, 2).' ₽.');
    }
}
