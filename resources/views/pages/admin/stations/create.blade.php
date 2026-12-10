@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold mb-6">📍 Новая станция</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('admin.stations.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Название</label>
                <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg" value="{{ old('name') }}">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Код (макс. 10 символов)</label>
                <input type="text" name="code" required maxlength="10" class="w-full px-4 py-2 border rounded-lg" value="{{ old('code') }}">
            </div>

            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Широта (lat)</label>
                    <input type="text" name="lat" required class="w-full px-4 py-2 border rounded-lg" value="{{ old('lat', '55.75') }}">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Долгота (lng)</label>
                    <input type="text" name="lng" required class="w-full px-4 py-2 border rounded-lg" value="{{ old('lng', '37.61') }}">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Вместимость</label>
                <input type="number" name="capacity" required class="w-full px-4 py-2 border rounded-lg" value="{{ old('capacity', 10) }}">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Статус</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg">
                    <option value="active">Активна</option>
                    <option value="closed">Закрыта</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Сохранить
            </button>
            <a href="{{ route('admin.stations') }}" class="ml-4 text-gray-600 hover:underline">Отмена</a>
        </form>
    </div>
</div>
@endsection