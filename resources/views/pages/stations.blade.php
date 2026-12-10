@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">📍 Станции велопроката</h1>
        <a href="{{ route('rides.index') }}" class="text-blue-600 hover:underline">Мои поездки →</a>
    </div>

      <!-- Контейнер для карты -->
    <div id="map" class="w-full h-96 rounded-lg shadow-md mb-8 z-0"></div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($stations as $station)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    {{ $station->name }}
                </h2>
                <p class="text-gray-500 text-sm mb-3">Код: {{ $station->code }}</p>

                <p class="mb-2">
                    <strong>Статус:</strong>
                    @if($station->status === 'active')
                        <span class="text-green-600 font-semibold">🟢 Активна</span>
                    @else
                        <span class="text-red-600 font-semibold">🔴 Закрыта</span>
                    @endif
                </p>

                <p class="text-gray-600 mb-1">
                    <strong>Вместимость:</strong> {{ $station->total_bikes_count }} / {{ $station->capacity }} мест
                </p>

                <p class="mb-3">
                    <strong>Доступно:</strong>
                    <span class="font-semibold {{ $station->available_bikes_count > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $station->available_bikes_count }}
                    </span>
                </p>

                @if($station->total_bikes_count > 0)
                    <div class="border-t pt-3 mt-3">
                        <p class="text-sm text-gray-500 mb-2">На станции стоят:</p>
                        <ul class="text-sm space-y-1">
                            @foreach($station->bikes as $bike)
                                <li class="flex justify-between items-center py-1">
                                    <span class="font-medium">{{ $bike->serial }}</span>
                                    
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs px-2 py-1 rounded
                                            @if($bike->status === 'available') bg-green-100 text-green-700
                                            @elseif($bike->status === 'in_ride') bg-blue-100 text-blue-700
                                            @elseif($bike->status === 'maintenance') bg-yellow-100 text-yellow-700
                                            @else bg-gray-100 text-gray-700
                                            @endif">
                                            @if($bike->status === 'available') Свободен
                                            @elseif($bike->status === 'in_ride') В поездке
                                            @elseif($bike->status === 'maintenance') Ремонт
                                            @else Списан
                                            @endif
                                        </span>

                                        @auth
                                            @if($bike->status === 'available' && auth()->user()->role->slug === 'client')
                                                <form action="{{ route('bikes.rent', $bike) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700 transition">
                                                        Арендовать
                                                    </button>
                                                </form>
                                            @endif
                                        @endauth
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <p class="text-sm text-gray-400 italic mt-3">Нет велосипедов</p>
                @endif
            </div>
        @endforeach
    </div>

    @if($stations->isEmpty())
        <p class="text-gray-500 text-center py-8">Станции не найдены</p>
    @endif
</div>

 <!-- скрипт подключения карты -->
<script src="https://api-maps.yandex.ru/2.1/?apikey=d744ba8d-a7b7-4b51-bd25-69d639ba2dc0&lang=ru_RU" type="text/javascript"></script>

<script>
    // Ждем загрузки API Яндекса
    ymaps.ready(init);

    function init() {
        // 1. Инициализируем карту
        var myMap = new ymaps.Map("map", {
            center: [55.7558, 37.6173], // Центр (Москва)
            zoom: 11,
            controls: ['zoomControl', 'fullscreenControl']
        });

        // 2. Получаем данные станций из Laravel (массив, который мы сформировали в контроллере)
        var stations = @json($mapStations);

        // 3. Ставим метки
        stations.forEach(function(station) {
            if (station.lat && station.lng) {
                var placemark = new ymaps.Placemark([station.lat, station.lng], {
                    balloonContentHeader: `<strong>${station.name}</strong>`,
                    balloonContentBody: `
                        <div style="font-size: 13px;">
                            Код: ${station.code}<br>
                            Доступно велосипедов: <b>${station.available_bikes_count}</b>
                        </div>
                    `,
                }, {
                    preset: 'islands#blueIcon' // Синяя капля
                });

                myMap.geoObjects.add(placemark);
            }
        });
    }
</script>
@endsection