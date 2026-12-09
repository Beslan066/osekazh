@extends('layouts.app')

@section('title', 'Документы — СШОР с.п. Экажево')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Официальные документы</h1>
        <p class="text-gray-500 mb-8">Уставные документы, правила приема и нормативные акты</p>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 divide-y divide-gray-100">
            @php
                $docs = [
                    ['name' => 'Устав учреждения СШОР с.п. Экажево', 'size' => 'PDF, 2.4 МБ'],
                    ['name' => 'Правила приема и зачисления спортсменов', 'size' => 'PDF, 850 КБ'],
                    ['name' => 'Заявление о приеме в спортивную школу (бланк)', 'size' => 'DOCX, 45 КБ'],
                    ['name' => 'Расписание учебно-тренировочных занятий', 'size' => 'PDF, 1.1 МБ'],
                    ['name' => 'Лицензия на осуществление образовательной деятельности', 'size' => 'PDF, 1.8 МБ'],
                ];
            @endphp

            @foreach($docs as $doc)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-gray-50 transition">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $doc['name'] }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $doc['size'] }}</div>
                    </div>
                    <a href="#" class="inline-flex items-center justify-center px-4 py-2 bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium text-sm rounded-lg transition">
                        Скачать файл
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
