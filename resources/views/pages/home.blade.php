@extends('layouts.app')

@section('title', 'Главная - BikeShare')

@section('content')
    <div class="text-center py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Добро пожаловать в BikeShare! 🚴
        </h1>
        <p class="text-xl text-gray-600 mb-8">
            Арендуй велосипед за пару кликов
        </p>

        @guest
            <div class="space-x-4">
                <a href="{{ route('register') }}" class="inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">
                    Начать кататься
                </a>
                <a href="{{ route('stations.index') }}" class="inline-block px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg border border-blue-600 hover:bg-blue-50">
                    Посмотреть станции
                </a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 max-w-2xl mx-auto">
                <h2 class="text-2xl font-bold mb-4">Привет, {{ auth()->user()->first_name }}! 👋</h2>
                <p class="text-gray-600 mb-6">Твоя роль: <strong>{{ auth()->user()->role->name }}</strong></p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('rides.index') }}" class="block p-4 bg-blue-50 rounded-lg hover:bg-blue-100">
                        <div class="text-2xl mb-2">🚲</div>
                        <div class="font-semibold">Мои поездки</div>
                    </a>

                    @if(auth()->user()->role->slug === 'client')
                        <a href="{{ route('wallet.index') }}" class="block p-4 bg-green-50 rounded-lg hover:bg-green-100">
                            <div class="text-2xl mb-2">💰</div>
                            <div class="font-semibold">Кошелёк</div>
                        </a>
                    @endif

                    @if(auth()->user()->role->slug === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block p-4 bg-purple-50 rounded-lg hover:bg-purple-100">
                            <div class="text-2xl mb-2">📊</div>
                            <div class="font-semibold">Админка</div>
                        </a>
                    @endif
                </div>
            </div>
        @endguest
    </div>
@endsection