@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold mb-6">🚲 Новый велосипед</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('admin.bikes.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Серийный номер</label>
                <input type="text" name="serial" required placeholder="Например, BIKE-0005" class="w-full px-4 py-2 border rounded-lg" value="{{ old('serial') }}">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Тип велосипеда</label>
                <select name="kind" class="w-full px-4 py-2 border rounded-lg">
                    <option value="city">Городской</option>
                    <option value="cargo">Грузовой</option>
                    <option value="sport">Спортивный</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Станция</label>
                <select name="station_id" required class="w-full px-4 py-2 border rounded-lg">
                    <option value="">-- Выберите станцию --</option>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}">{{ $station->name }} ({{ $station->code }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Статус</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg">
                    <option value="available">Свободен</option>
                    <option value="maintenance">На ремонте</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Сохранить
            </button>
            <a href="{{ route('admin.bikes') }}" class="ml-4 text-gray-600 hover:underline">Отмена</a>
        </form>
    </div>
</div>
@endsection