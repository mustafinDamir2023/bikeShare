@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-center">Вход в систему</h1>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2" for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 mb-2" for="password">Пароль</label>
            <input type="password" name="password" id="password" required 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
            Войти
        </button>
    </form>

    <p class="text-center text-gray-600 mt-4 text-sm">
        Нет аккаунта? <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Зарегистрироваться</a>
    </p>
</div>
@endsection