@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">🔧 Сообщить о поломке</h1>
        <a href="{{ route('home') }}" class="text-blue-600 hover:underline">На главную</a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('maintenance-requests.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="bike_id">Выберите велосипед</label>
                <select name="bike_id" id="bike_id" required 
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Выберите велосипед --</option>
                    @foreach($bikes as $bike)
                        <option value="{{ $bike->id }}" {{ old('bike_id') == $bike->id ? 'selected' : '' }}>
                            {{ $bike->serial }} (Статус: {{ $bike->status }})
                        </option>
                    @endforeach
                </select>
                @error('bike_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="kind">Тип проблемы</label>
                <select name="kind" id="kind" required 
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Что случилось? --</option>
                    <option value="flat_tire" {{ old('kind') == 'flat_tire' ? 'selected' : '' }}>Пробито колесо</option>
                    <option value="battery" {{ old('kind') == 'battery' ? 'selected' : '' }}>Проблема с батареей</option>
                    <option value="repair" {{ old('kind') == 'repair' ? 'selected' : '' }}>Сломался механизм</option>
                    <option value="routine" {{ old('kind') == 'routine' ? 'selected' : '' }}>Плановое ТО</option>
                </select>
                @error('kind') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="description">Описание проблемы</label>
                <textarea name="description" id="description" rows="4" required
                          placeholder="Опишите подробнее, что случилось..."
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Отправить заявку
            </button>
        </form>
    </div>
</div>
@endsection