@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold mb-6">📝 Мои работы</h1>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Дата</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Действие</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Велосипед</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Клиент</th>
                    <th class="px-6 py-3 text-sm font-semibold text-gray-600">Описание поломки</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm whitespace-nowrap">
                               {{-- Если дата есть, выводим её как строку --}}
                               {{ $log->created_at ?? '—' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($log->action === 'Взял в работу')
                                <span class="text-yellow-600 font-medium">⏳ {{ $log->action }}</span>
                            @else
                                <span class="text-green-600 font-medium">✅ {{ $log->action }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-semibold">
                            {{ $log->request->bike->serial ?? '—' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $log->request->reporter->first_name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $log->request->description ?? '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            У вас пока нет завершенных работ.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection