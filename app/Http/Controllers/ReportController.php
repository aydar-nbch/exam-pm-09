<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Получаем данные пользователя
        $user = auth()->user();

        // Получаем категории
        $categories = DB::table('categories')->get();

        return view('report', compact('user', 'categories'));
    }

    // Сохранение заявления в базу данных
    public function store(Request $request)
    {
        // Валидация данных формы
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'description'    => 'required|string',
            'date_incident'  => 'required|date',
            'contact_method' => 'required|in:email,sms',
            'contact_value'  => 'required|string|max:255',
        ]);

        // Создаем новую запись в таблице reports
        Report::create([
            'user_id'       => auth()->id(), // Получаем ID авторизованного пользователя напрямую
            'title'         => $validated['title'],
            'category_id'   => $validated['category_id'],
            'description'   => $validated['description'],
            'status'        => 'Новый',
            'date_incident' => $validated['date_incident'],
            'contact'       => $validated['contact_method'],
        ]);

        return redirect()->back()->with('success', 'Заявление успешно зарегистрировано!');
    }

    public function myReports()
    {
        // Получаем заявления текущего авторизованного пользователя
        $reports = DB::table('reports')
            ->join('categories', 'reports.category_id', '=', 'categories.id')
            ->where('reports.user_id', auth()->id())
            ->select('reports.*', 'categories.name as category_name')
            ->orderBy('reports.created_at', 'desc')
            ->get();

        return view('myreports', compact('reports'));
    }
}
