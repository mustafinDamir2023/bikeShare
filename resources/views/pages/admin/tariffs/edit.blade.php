@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold mb-6">💳 Редактирование тарифа: {{ strtoupper($tariff->bike_kind) }}</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('admin.tariffs.update', $tariff) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Тип велосипеда</label>
                <select name="bike_kind" required class="w-full px-4 py-2 border rounded-lg">
                    <option value="city" {{ old('bike_kind', $tariff->bike_kind) == 'city' ? 'selected' : '' }}>Городской (city)</option>
                    <option value="cargo" {{ old('bike_kind', $tariff->bike_kind) == 'cargo' ? 'selected' : '' }}>Грузовой (cargo)</option>
                    <option value="sport" {{ old('bike_kind', $tariff->bike_kind) == 'sport' ? 'selected' : '' }}>Спортивный (sport)</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Плата за разблокировку (₽)</label>
                <input type="number" step="0.01" name="unlock_fee" required class="w-full px-4 py-2 border rounded-lg" value="{{ old('unlock_fee', $tariff->unlock_fee) }}">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Цена за минуту (₽)</label>
                <input type="number" step="0.01" name="per_minute" required class="w-full px-4 py-2 border rounded-lg" value="{{ old('per_minute', $tariff->per_minute) }}">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Бесплатные минуты</label>
                <input type="number" name="free_minutes" required class="w-full px-4 py-2 border rounded-lg" value="{{ old('free_minutes', $tariff->free_minutes) }}">
            </div>

            {{-- Статус (is_active) мы пока не трогаем, чтобы не сломать уникальность, 
                 но если нужно, можно добавить чекбокс --}}

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Сохранить изменения
            </button>
            <a href="{{ route('admin.tariffs') }}" class="ml-4 text-gray-600 hover:underline">Отмена</a>
        </form>
    </div>
</div>
@endsection