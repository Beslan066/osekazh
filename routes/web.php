<?php

use App\Http\Controllers\AdminController;
use App\Models\Document;
use App\Models\News;
use App\Http\Middleware\AdminAuth;

use Illuminate\Support\Facades\Route;

// Публичные страницы
Route::get('/', function () {
    $news = News::latest()->take(3)->get();
    return view('home', compact('news'));
})->name('home');


Route::get('/documents', function () {
    $documents = Document::latest()->get();
    return view('documents', compact('documents'));
})->name('documents');

Route::get('/contacts', function () {
    return view('contacts');
})->name('contacts');

Route::get('/news', function () {
    $news = News::latest()->paginate(6);
    return view('news', compact('news'));
})->name('news');




Route::get('/news/{news}', function (News $news) {
    return view('news-show', compact('news'));
})->name('news.show');


// Открытые маршруты входа
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');

// Защищенная админ-панель
Route::prefix('admin')->name('admin.')->middleware(AdminAuth::class)->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::post('/news', [AdminController::class, 'storeNews'])->name('news.store');
    Route::delete('/news/{news}', [AdminController::class, 'destroyNews'])->name('news.destroy');
    Route::post('/documents', [AdminController::class, 'storeDocument'])->name('documents.store');
    Route::delete('/documents/{document}', [AdminController::class, 'destroyDocument'])->name('documents.destroy');
});