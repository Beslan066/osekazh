<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Главная страница админки
    public function index()
    {
        $news = News::latest()->get();
        $documents = Document::latest()->get();

        return view('admin.index', compact('news', 'documents'));
    }

    // Сохранение новости
    public function storeNews(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:5120', // до 5 МБ
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($data);

        return back()->with('success', 'Новость добавлена');
    }

    // Удаление новости
    public function destroyNews(News $news)
    {
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }
        $news->delete();

        return back()->with('success', 'Новость удалена');
    }

    // Сохранение документа
    public function storeDocument(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // до 10 МБ
        ]);

        $data['file'] = $request->file('file')->store('documents', 'public');

        Document::create($data);

        return back()->with('success', 'Документ загружен');
    }

    // Удаление документа
    public function destroyDocument(Document $document)
    {
        Storage::disk('public')->delete($document->file);
        $document->delete();

        return back()->with('success', 'Документ удален');
    }

    // Показать форму входа
public function showLogin()
{
    if (session('is_admin')) {
        return redirect()->route('admin.index');
    }

    return view('admin.login');
}

// Проверить логин и пароль
public function login(Request $request)
{
    $request->validate([
        'login' => 'required',
        'password' => 'required',
    ]);

        if (
        $request->login === config('app.admin_login') &&
        $request->password === config('app.admin_password')
    ) {
        session(['is_admin' => true]);
        return redirect()->route('admin.index');
    }


    return back()->withErrors(['login' => 'Неверный логин или пароль']);
}

// Выйти из админки
public function logout()
{
    session()->forget('is_admin');
    return redirect()->route('home');
}
}
