@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">💰 Мой кошелёк</h1>
        <a href="{{ route('home') }}" class="text-blue-600 hover:underline">На главную</a>
    </div>

    <!-- Карточка баланса -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-xl shadow-lg p-8 mb-8 flex justify-between items-center">
        <div>
            <p class="text-blue-200 text-sm mb-1 uppercase tracking-wider">Текущий баланс</p>
            <p class="text-5xl font-bold">{{ number_format($wallet->balance, 2, '.', ' ') }} ₽</p>
        </div>
        
        <form action="{{ route('wallet.topup') }}" method="POST">
            @csrf
            <button type="submit" class="bg-white text-blue-700 px-6 py-3 rounded-lg font-bold shadow hover:bg-gray-100 transition">
                Пополнить на 500 ₽
            </button>
        </form>
    </div>

    <!-- История операций -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-800">История операций</h2>
        </div>
        <ul class="divide-y divide-gray-200">
            @forelse($transactions as $tx)
                <li class="px-6 py-4 flex justify-between items-center hover:bg-gray-50">
                    <div>
                        <p class="font-medium text-gray-800">
                            @if($tx->kind === 'topup') Пополнение кошелька
                            @elseif($tx->kind === 'ride_charge') Оплата поездки
                            @elseif($tx->kind === 'refund') Возврат средств
                            @else {{ $tx->kind }} @endif
                        </p>
                        <p class="text-sm text-gray-500">
                            {{ $tx->created_at ? \Carbon\Carbon::parse($tx->created_at)->format('d.m.Y H:i') : '' }}
                            @if($tx->description) — {{ $tx->description }} @endif
                        </p>
                    </div>
                    <span class="font-bold text-lg {{ $tx->amount > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $tx->amount > 0 ? '+' : '' }}{{ number_format($tx->amount, 2) }} ₽
                    </span>
                </li>
            @empty
                <li class="px-6 py-8 text-center text-gray-500">
                    <div class="text-4xl mb-2">💸</div>
                    История операций пока пуста.
                </li>
            @endforelse
        </ul>
    </div>
</div>
@endsection