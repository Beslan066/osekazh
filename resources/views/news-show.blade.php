@extends('layouts.app')

@section('title', $news->title . ' — СШОР с.п. Экажево')

@section('content')
<article class="max-w-4xl mx-auto px-4 py-12">
    <a href="{{ route('news') }}" class="inline-flex items-center text-sm font-medium text-blue-700 hover:text-blue-900 mb-6">
        ← Все новости
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($news->image)
            <div class="w-full max-h-[480px] overflow-hidden bg-gray-100">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 md:p-10">
            <div class="text-sm text-gray-400 mb-3">
                Опубликовано: {{ $news->created_at->format('d.m.Y') }}
            </div>

            <h1 class="text-2xl md:text-4xl font-bold text-gray-900 leading-tight mb-6">
                {{ $news->title }}
            </h1>

            <div class="text-gray-700 text-base md:text-lg leading-relaxed space-y-4">
                {!! nl2br(e($news->description)) !!}
            </div>
        </div>
    </div>
</article>
@endsection
