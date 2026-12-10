<nav class="bg-white shadow-sm border-b">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">

            {{-- Логотип --}}
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <span class="text-2xl">🚴</span>
                <span class="text-xl font-bold text-blue-600">BikeShare</span>
            </a>

            {{-- Меню (десктоп) --}}
            <div class="hidden md:flex items-center space-x-1">
                @auth
                    {{-- Общий пункт для всех --}}
                    <a href="{{ route('rides.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                        🚲 Поездки
                    </a>

                    <a href="{{ route('stations.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                        📍 Станции
                    </a>

                                   {{-- Только Client --}}
                    @if(auth()->user()->role->slug === 'client')
                        <a href="{{ route('wallet.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                            💰 Кошелёк
                        </a>

                        <a href="{{ route('maintenance-requests.create') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                            🔧 Поломка
                        </a>
                    @endif

                    {{-- Только Mechanic --}}
                    @if(auth()->user()->role->slug === 'mechanic')
                        <a href="{{ route('maintenance.requests') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                            📋 Запросы
                        </a>
                        <a href="{{ route('maintenance.logs') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                            📝 Мои работы
                        </a>
                    @endif

                    {{-- Только Admin --}}
                    @if(auth()->user()->role->slug === 'admin')
                        <div class="relative group">
                            <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600 flex items-center">
                                ⚙️ Админка
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            {{-- Выпадающее меню --}}
                            <div class="absolute left-0 mt-2 w-56 bg-white border rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📊 Дашборд</a>
                                <a href="{{ route('admin.users') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">👥 Пользователи</a>
                                <a href="{{ route('admin.stations') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📍 Станции</a>
                                <a href="{{ route('admin.bikes') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🚲 Велосипеды</a>
                                <a href="{{ route('admin.tariffs') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💳 Тарифы</a>
                            </div>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-blue-50">Войти</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700">Регистрация</a>
                @endauth
            </div>

            {{-- Профиль пользователя --}}
            <div class="hidden md:flex items-center space-x-3">
                @auth
                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-900">
                            {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ auth()->user()->role->name }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                            Выйти
                        </button>
                    </form>
                @endauth
            </div>

            {{-- Бургер-меню для мобильных --}}
            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Мобильное меню (скрыто по умолчанию) --}}
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            @auth
                <a href="{{ route('rides.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">🚲 Поездки</a>
                <a href="{{ route('stations.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">📍 Станции</a>

                @if(auth()->user()->role->slug === 'client')
                    <a href="{{ route('wallet.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">💰 Кошелёк</a>
                    <a href="{{ route('maintenance-requests.create') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">🔧 Поломка</a>
                @endif

                @if(auth()->user()->role->slug === 'mechanic')
                    <a href="{{ route('maintenance.requests') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">📋 Запросы</a>
                    <a href="{{ route('maintenance.logs') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">📝 Мои работы</a>
                @endif

                @if(auth()->user()->role->slug === 'admin')
                    <div class="border-t my-2"></div>
                    <p class="px-3 py-1 text-xs text-gray-500 uppercase">Админка</p>
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">📊 Дашборд</a>
                    <a href="{{ route('admin.users') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">👥 Пользователи</a>
                    <a href="{{ route('admin.stations') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">📍 Станции</a>
                    <a href="{{ route('admin.bikes') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">🚲 Велосипеды</a>
                    <a href="{{ route('admin.tariffs') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">💳 Тарифы</a>
                @endif

                <div class="border-t my-2"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50">
                        Выйти
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-blue-50">Войти</a>
                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-base font-medium bg-blue-600 text-white hover:bg-blue-700">Регистрация</a>
            @endauth
        </div>
    </div>

    {{-- Скрипт для мобильного меню --}}
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</nav>