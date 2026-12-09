@extends('layouts.app')

@section('title', 'Новости — СШОР с.п. Экажево')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Новости школы</h1>
        <p class="text-gray-500">Соревнования, достижения воспитанников и важные объявления</p>
    </div>

    <!-- Сетка новостей -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($news as $item)
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <!-- Фотография -->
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
                        <h2 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2">
                            <a href="{{ route('news.show', $item) }}" class="hover:text-blue-700 transition">
                                {{ $item->title }}
                            </a>
                        </h2>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($item->description, 120) }}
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
            <div class="col-span-3 bg-white rounded-xl border border-gray-100 p-10 text-center text-gray-500">
                Новостей пока нет. Добавьте первую новость через админ-панель.
            </div>
        @endforelse
    </div>

    <!-- Пагинация -->
    @if($news->hasPages())
        <div class="mt-10">
            {{ $news->links() }}
        </div>
    @endif
</div>
@endsection
