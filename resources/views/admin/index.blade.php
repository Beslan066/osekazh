@extends('layouts.app')

@section('title', 'Админ-панель — СШОР с.п. Экажево')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Управление сайтом</h1>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- БЛОК НОВОСТЕЙ -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Добавить новость</h2>
                <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Заголовок (Title)</label>
                        <input type="text" name="title" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                        <textarea name="description" rows="4" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Фотография</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-600">
                    </div>
                    <button type="submit" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                        Опубликовать новость
                    </button>
                </form>
            </div>

            <!-- Список новостей -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4">Опубликованные новости ({{ $news->count() }})</h3>
                <div class="divide-y divide-gray-100">
                    @forelse($news as $item)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" class="w-12 h-12 object-cover rounded">
                                @endif
                                <div>
                                    <div class="font-medium text-sm text-gray-900">{{ $item->title }}</div>
                                    <div class="text-xs text-gray-400">{{ $item->created_at->format('d.m.Y') }}</div>
                                </div>
                            </div>
                            <form action="{{ route('admin.news.destroy', $item) }}" method="POST" onsubmit="return confirm('Удалить новость?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium">Удалить</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Новостей пока нет.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- БЛОК ДОКУМЕНТОВ -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Загрузить документ</h2>
                <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Название документа (Title)</label>
                        <input type="text" name="title" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Файл (PDF, Word, Excel)</label>
                        <input type="file" name="file" required class="w-full text-sm text-gray-600">
                    </div>
                    <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-blue-950 font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                        Загрузить документ
                    </button>
                </form>
            </div>

            <!-- Список документов -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4">Загруженные документы ({{ $documents->count() }})</h3>
                <div class="divide-y divide-gray-100">
                    @forelse($documents as $doc)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div>
                                <div class="font-medium text-sm text-gray-900">{{ $doc->title }}</div>
                                <a href="{{ asset('storage/' . $doc->file) }}" target="_blank" class="text-xs text-blue-600 hover:underline">Открыть файл</a>
                            </div>
                            <form action="{{ route('admin.documents.destroy', $doc) }}" method="POST" onsubmit="return confirm('Удалить документ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium">Удалить</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Документов пока нет.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
