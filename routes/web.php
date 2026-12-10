<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\StationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Публичные страницы
|--------------------------------------------------------------------------
*/

// Главная
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Регистрация
Route::get('/register', function () {
    return view('pages.register');
})->name('register');

// Обработка формы регистрации
Route::post('/register', [AuthController::class, 'webRegister'])->name('register.store');

// Логин (ВЕБ)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'webLogin'])->name('login.store');
Route::post('/logout', [AuthController::class, 'webLogout'])->name('logout');

// Список станций (публичный)
Route::get('/stations', [StationController::class, 'index'])->name('stations.index');

// Аренда велосипеда
Route::post('/bikes/{bike}/rent', [ClientController::class, 'rentBike'])->name('bikes.rent');

// Завершение поездки
Route::post('/rides/{ride}/complete', [ClientController::class, 'completeRide'])->name('rides.complete');
/*
|--------------------------------------------------------------------------
| Для авторизованных пользователей (client, mechanic, admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/rides', [ClientController::class, 'rides'])->name('rides.index');
    Route::post('/rides/{ride}/complete', [ClientController::class, 'completeRide'])->name('rides.complete');

    Route::get('/wallet', [ClientController::class, 'wallet'])->name('wallet.index');
    Route::post('/wallet/topup', [ClientController::class, 'topUpWallet'])->name('wallet.topup');

    Route::get('/maintenance-requests/create', [ClientController::class, 'createMaintenanceRequest'])->name('maintenance-requests.create');
    Route::post('/maintenance-requests', [ClientController::class, 'storeMaintenanceRequest'])->name('maintenance-requests.store');
});

/*
|--------------------------------------------------------------------------
| Админка (ТОЛЬКО admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Дашборд
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Станции
    Route::get('/stations', [AdminController::class, 'stations'])->name('stations');
    Route::get('/stations/create', [AdminController::class, 'createStation'])->name('stations.create');
    Route::post('/stations', [AdminController::class, 'storeStation'])->name('stations.store');

    // Велосипеды
    Route::get('/bikes', [AdminController::class, 'bikes'])->name('bikes');
    Route::get('/bikes/create', [AdminController::class, 'createBike'])->name('bikes.create');
    Route::post('/bikes', [AdminController::class, 'storeBike'])->name('bikes.store');

    // Пользователи
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');

    // Тарифы
    Route::get('/tariffs', [AdminController::class, 'tariffs'])->name('tariffs');
    Route::get('/tariffs/{tariff}/edit', [AdminController::class, 'editTariff'])->name('tariffs.edit');
    Route::put('/tariffs/{tariff}', [AdminController::class, 'updateTariff'])->name('tariffs.update');
});

/*
|--------------------------------------------------------------------------
| Кабинет механика (ТОЛЬКО mechanic)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:mechanic'])->prefix('maintenance')->name('maintenance.')->group(function () {
    Route::get('/requests', [MechanicController::class, 'requests'])->name('requests');
    Route::post('/requests/{requestModel}/take', [MechanicController::class, 'takeRequest'])->name('requests.take');
    Route::post('/requests/{requestModel}/complete', [MechanicController::class, 'completeRequest'])->name('requests.complete');

    Route::get('/logs', [MechanicController::class, 'logs'])->name('logs');
});
