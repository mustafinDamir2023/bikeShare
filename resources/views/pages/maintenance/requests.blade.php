@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">📋 Заявки на ремонт</h1>
        <a href="{{ route('maintenance.logs') }}" class="text-blue-600 hover:underline">Мои работы →</a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Дата</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Велосипед</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Клиент</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Тип / Описание</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Статус</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($requests as $req)
                    <tr class="hover:bg-gray-50">
                        <!-- Безопасный вывод даты (чтобы не было ошибок) -->
                        <td class="px-6 py-4 text-sm whitespace-nowrap">
                            {{ $req->created_at ? \Carbon\Carbon::parse($req->created_at)->format('d.m.Y H:i') : '—' }}
                        </td>
                        
                        <td class="px-6 py-4 font-semibold">{{ $req->bike->serial ?? '—' }}</td>
                        
                        <td class="px-6 py-4">
                            {{ $req->reporter->first_name ?? 'Неизвестно' }}<br>
                            <span class="text-xs text-gray-500">{{ $req->reporter->phone ?? '' }}</span>
                        </td>
                        
                        <td class="px-6 py-4">
                            <span class="font-medium text-blue-600">{{ $req->kind }}</span><br>
                            <span class="text-sm text-gray-600">{{ $req->description }}</span>
                        </td>
                        
                        <td class="px-6 py-4">
                            @if($req->status === 'open')
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold uppercase">Открыта</span>
                            @elseif($req->status === 'in_progress')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold uppercase">В работе</span>
                            @elseif($req->status === 'done')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold uppercase">Завершена</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-bold uppercase">{{ $req->status }}</span>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4">
                            @if($req->status === 'open')
                                <form action="{{ route('maintenance.requests.take', $req) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition">
                                        Взять в работу
                                    </button>
                                </form>
                            @elseif($req->status === 'in_progress')
                                <form action="{{ route('maintenance.requests.complete', $req) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition">
                                        Завершить
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-sm font-medium">✓ Готово</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <div class="text-4xl mb-2">🎉</div>
                            Нет активных заявок. Все велосипеды в порядке!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection