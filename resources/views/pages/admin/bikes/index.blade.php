@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">🚲 Велосипеды</h1>
        <a href="{{ route('admin.bikes.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Добавить велосипед
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Серийный номер</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Тип</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Станция</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($bikes as $bike)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono text-sm font-semibold">{{ $bike->serial }}</td>
                        <td class="px-6 py-4">{{ $bike->kind }}</td>
                        <td class="px-6 py-4">{{ $bike->station->name ?? 'Неизвестно' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-bold uppercase
                                @if($bike->status === 'available') bg-green-100 text-green-800
                                @elseif($bike->status === 'in_ride') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ $bike->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">Нет велосипедов</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection