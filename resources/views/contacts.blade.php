@extends('layouts.app')

@section('title', 'Контакты — СШОР с.п. Экажево')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Контакты</h1>
        <p class="text-gray-500 mb-8">Свяжитесь с администрацией школы или приходите на просмотр</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-400 uppercase">Адрес</h3>
                    <p class="text-gray-900 font-medium mt-1">386140, Республика Ингушетия, Назрановский район, с.п. Экажево</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-400 uppercase">Телефон приемной</h3>
                    <p class="text-gray-900 font-medium mt-1">+7 (928) 746-46-99</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-400 uppercase">Электронная почта</h3>
                    <p class="text-gray-900 font-medium mt-1">info@sshor-ekazhevo.ru</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-400 uppercase">Режим работы</h3>
                    <p class="text-gray-900 font-medium mt-1">Пн–Сб: 08:00 – 20:00<br>Вс: выходной (соревновательные дни по графику)</p>
                </div>
            </div>
        </div>
    </div>
@endsection
