@extends('layouts.app')

@section('title', 'Главная — СШОР с.п. Экажево')

@section('content')
    <!-- Баннер -->
    <section class="bg-blue-800 text-white py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-5xl font-bold mt-4 max-w-3xl leading-tight">
                Спортивная школа олимпийского резерва с.п. Экажево
            </h1>
            <p class="mt-4 text-blue-100 max-w-2xl text-lg">
                Воспитываем чемпионов, укрепляем характер и развиваем детский и юношеский спорт.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('contacts') }}" class="bg-amber-500 hover:bg-amber-400 text-blue-950 font-semibold px-6 py-3 rounded-lg transition">
                    Записаться в секцию
                </a>
                <a href="{{ route('documents') }}" class="bg-blue-700 hover:bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg transition">
                    Документы для поступления
                </a>
            </div>
        </div>
    </section>

    <!-- Блок новостей на главной -->
    <section class="max-w-6xl mx-auto px-4 py-12">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Последние новости</h2>
                <p class="text-gray-500 text-sm mt-1">События, соревнования и объявления школы</p>
            </div>
            <a href="{{ route('news') }}" class="text-blue-700 hover:text-blue-900 font-medium text-sm">
                Все новости →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse($news as $item)
        <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
            <div>
                <!-- Фотография новости -->
                <a href="{{ route('news.show', $item) }}" class="block h-48 bg-blue-50 overflow-hidden">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-blue-300 font-semibold text-sm">
                            СШОР с.п. Экажево
                        </div>
                    @endif
                </a>

                <div class="p-6 pb-2">
                    <div class="text-xs text-gray-400 mb-2">
                        {{ $item->created_at->format('d.m.Y') }}
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2">
                        <a href="{{ route('news.show', $item) }}" class="hover:text-blue-700 transition">
                            {{ $item->title }}
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ \Illuminate\Support\Str::limit($item->description, 110) }}
                    </p>
                </div>
            </div>

            <div class="px-6 pb-6 pt-3">
                <a href="{{ route('news.show', $item) }}" class="inline-flex items-center text-blue-700 font-medium text-sm hover:text-blue-900">
                    Читать полностью →
                </a>
            </div>
        </article>
    @empty
        <p class="text-gray-500 col-span-3">Новостей пока нет.</p>
    @endforelse
</div>

    </section>
@endsection
