<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BikeShare')</title>

    {{-- Tailwind CSS через CDN (для быстрого старта) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Кастомные стили --}}
    <style>
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    {{-- Верхняя навигация --}}
    <x-navbar />

    {{-- Основной контент --}}
    <main class="flex-grow container mx-auto px-4 py-6">
        {{-- Flash-сообщения (успех/ошибка) --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- контент дочерних страниц --}}
        @yield('content')
    </main>

    {{-- Подвал --}}
    <footer class="bg-white border-t mt-auto">
        <div class="container mx-auto px-4 py-6 text-center text-gray-500 text-sm">
            © {{ date('Y') }} BikeShare. Все права защищены.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>