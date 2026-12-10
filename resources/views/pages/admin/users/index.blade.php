@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold mb-6">👥 Пользователи</h1>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Имя</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Email</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Роль</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Баланс</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Статус</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold">{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold uppercase">
                                {{ $user->role->name ?? 'Нет роли' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-green-600">
                            {{ $user->wallet ? number_format($user->wallet->balance, 2) . ' ₽' : '—' }}
                        </td>

                        <td class="px-6 py-4">
                            @if($user->status === 'active')
                                <span class="text-green-600 font-bold">Активен</span>
                            @else
                                <span class="text-red-600 font-bold">Забанен</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                @csrf
                                @if($user->status === 'active')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">
                                        Забанить
                                    </button>
                                @else
                                    <button type="submit" class="text-green-600 hover:underline font-medium">
                                        Разбанить
                                    </button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Пользователи не найдены.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection