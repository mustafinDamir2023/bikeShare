@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold mb-6">⚙️ Админ-панель</h1>

    <!-- Блок со статистикой -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
            <p class="text-gray-500 text-sm font-semibold uppercase">Пользователи</p>
            <p class="text-3xl font-bold">{{ $stats['users_count'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
            <p class="text-gray-500 text-sm font-semibold uppercase">Станции</p>
            <p class="text-3xl font-bold">{{ $stats['stations_count'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow border-l-4 border-yellow-500">
            <p class="text-gray-500 text-sm font-semibold uppercase">Велосипеды</p>
            <p class="text-3xl font-bold">{{ $stats['bikes_count'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow border-l-4 border-red-500">
            <p class="text-gray-500 text-sm font-semibold uppercase">Активные поездки</p>
            <p class="text-3xl font-bold">{{ $stats['active_rides_count'] }}</p>
        </div>
    </div>

    <!-- Блок с быстрыми ссылками -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.stations') }}" class="block p-6 bg-white shadow rounded-lg hover:shadow-md transition">
            <h2 class="text-xl font-bold mb-2">📍 Станции</h2>
            <p class="text-gray-600 text-sm">Добавляйте новые станции или редактируйте существующие.</p>
        </a>
        
        <a href="{{ route('admin.bikes') }}" class="block p-6 bg-white shadow rounded-lg hover:shadow-md transition">
            <h2 class="text-xl font-bold mb-2">🚲 Велосипеды</h2>
            <p class="text-gray-600 text-sm">Добавляйте новые велосипеды на станции.</p>
        </a>

        <a href="{{ route('admin.users') }}" class="block p-6 bg-white shadow rounded-lg hover:shadow-md transition">
            <h2 class="text-xl font-bold mb-2">👥 Пользователи</h2>
            <p class="text-gray-600 text-sm">Управление клиентами и механиками (блокировка/разблокировка).</p>
        </a>

        <a href="{{ route('admin.tariffs') }}" class="block p-6 bg-white shadow rounded-lg hover:shadow-md transition">
            <h2 class="text-xl font-bold mb-2">💳 Тарифы</h2>
            <p class="text-gray-600 text-sm">Настройка цен за разблокировку и минуты поездки.</p>
        </a>
    </div>
</div>
@endsection