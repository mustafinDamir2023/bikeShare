@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-6">
         <h1 class="text-3xl font-bold">💳 Управление тарифами</h1>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Тип велосипеда</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Разблокировка</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">За минуту</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Бесплатные мин.</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Статус</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($tariffs as $tariff)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold uppercase">{{ $tariff->bike_kind }}</td>
                        <td class="px-6 py-4">{{ number_format($tariff->unlock_fee, 2) }} ₽</td>
                        <td class="px-6 py-4">{{ number_format($tariff->per_minute, 2) }} ₽</td>
                        <td class="px-6 py-4">{{ $tariff->free_minutes }}</td>
                        <td class="px-6 py-4">
                            @if($tariff->is_active)
                                <span class="text-green-600 font-bold">Активен</span>
                            @else
                                <span class="text-red-600 font-bold">Отключен</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.tariffs.edit', $tariff) }}" class="text-blue-600 hover:underline font-medium">
                                Редактировать
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection