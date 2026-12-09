<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'СШОР с.п. Экажево')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- Хедер -->
    <header class="bg-blue-900 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div>
                    <div class="font-bold text-lg leading-tight">СШОР с.п. Экажево</div>
                    <div class="text-xs text-blue-200">Спортивная школа олимпийского резерва</div>
                </div>
            </a>

            <!-- Навигация -->
            <nav class="flex flex-wrap gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition {{ request()->routeIs('home') ? 'text-amber-400 underline underline-offset-4' : '' }}">Главная</a>
                <a href="{{ route('news') }}" class="hover:text-amber-400 transition {{ request()->routeIs('news') ? 'text-amber-400 underline underline-offset-4' : '' }}">Новости</a>
                <a href="{{ route('documents') }}" class="hover:text-amber-400 transition {{ request()->routeIs('documents') ? 'text-amber-400 underline underline-offset-4' : '' }}">Документы</a>
                <a href="{{ route('contacts') }}" class="hover:text-amber-400 transition {{ request()->routeIs('contacts') ? 'text-amber-400 underline underline-offset-4' : '' }}">Контакты</a>
            </nav>
        </div>
    </header>

    <!-- Основной контент -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="bg-slate-900 text-slate-300 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <h3 class="text-white font-bold text-base mb-2">СШОР с.п. Экажево</h3>
                <p class="text-slate-400">Подготовка спортивного резерва и развитие массового спорта в Республике Ингушетия.</p>
            </div>
            <div>
                <h3 class="text-white font-bold text-base mb-2">Разделы</h3>
                <ul class="space-y-1">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Главная</a></li>
                    <li><a href="{{ route('news') }}" class="hover:text-white">Новости</a></li>
                    <li><a href="{{ route('documents') }}" class="hover:text-white">Документы</a></li>
                    <li><a href="{{ route('contacts') }}" class="hover:text-white">Контакты</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold text-base mb-2">Контакты</h3>
                <p class="text-slate-400">Республика Ингушетия, Назрановский район, с.п. Экажево</p>
                <p class="text-slate-400 mt-1">Тел.: +7 (8732) 00-00-00</p>
                <p class="text-slate-400">Email: info@sshor-ekazhevo.ru</p>
            </div>
        </div>
        <div class="border-t border-slate-800 text-center py-4 text-xs text-slate-500">
            © {{ date('Y') }} ГБУ ДО «СШОР с.п. Экажево». Все права защищены.
        </div>
    </footer>

</body>
</html>
