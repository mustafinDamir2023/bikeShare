@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-center">Регистрация</h1>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        
        <div class="flex gap-4 mb-4">
            <div class="w-1/2">
                <label class="block text-gray-700 mb-2" for="first_name">Имя</label>
                <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="w-1/2">
                <label class="block text-gray-700 mb-2" for="last_name">Фамилия</label>
                <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2" for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2" for="phone">Телефон (необязательно)</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2" for="password">Пароль</label>
            <input type="password" name="password" id="password" required 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 mb-2" for="password_confirmation">Подтверждение пароля</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
            Зарегистрироваться
        </button>
    </form>

    <p class="text-center text-gray-600 mt-4 text-sm">
        Уже есть аккаунт? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Войти</a>
    </p>
</div>
@endsection