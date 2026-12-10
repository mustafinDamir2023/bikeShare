@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">📍 Станции</h1>
        <a href="{{ route('admin.stations.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Добавить станцию
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Код</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Название</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Статус</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Вместимость</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Велосипедов (всего)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($stations as $station)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono text-sm">{{ $station->code }}</td>
                        <td class="px-6 py-4 font-semibold">{{ $station->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-bold uppercase {{ $station->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $station->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $station->capacity }}</td>
                        <td class="px-6 py-4">{{ $station->bikes_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">Нет станций</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection