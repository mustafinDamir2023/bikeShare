@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">🚲 Мои поездки</h1>
        <a href="{{ route('rides.index') }}" class="text-blue-600 hover:underline">Обновить</a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Код</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Велосипед</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Маршрут</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Время</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Стоимость</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($rides as $ride)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono text-sm">{{ $ride->code }}</td>
                        
                        <td class="px-6 py-4">
                            <span class="font-semibold">{{ $ride->bike->serial ?? 'Удален' }}</span>
                        </td>
                        
                        <td class="px-6 py-4">
                            {{ $ride->startStation->name ?? '—' }} 
                            @if($ride->finished_at)
                                → {{ $ride->endStation->name }}
                            @else
                                <span class="text-green-600 font-bold ml-1">(В процессе)</span>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4">
                            {{ $ride->started_at->format('d.m.Y H:i') }}
                            @if($ride->finished_at)
                                <br><span class="text-gray-500 text-sm">До: {{ $ride->finished_at->format('H:i') }}</span>
                                <br><span class="text-gray-400 text-xs">{{ $ride->minutes }} мин.</span>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 font-semibold">
                  @if($ride->status === 'active')
             <form action="{{ route('rides.complete', $ride) }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 transition">
                Завершить
            </button>
        </form>
    @else
        {{ $ride->amount > 0 ? number_format($ride->amount, 2) . ' ₽' : '—' }}
    @endif
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                            <div class="text-4xl mb-2">🚲</div>
                            У вас пока нет поездок. Самое время начать!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection