<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // Начинаем построение запроса с джоинами, чтобы получить категорию и автора
        $query = DB::table('reports')
            ->join('categories', 'reports.category_id', '=', 'categories.id')
            ->join('users', 'reports.user_id', '=', 'users.id')
            ->select(
                'reports.*',
                'categories.name as category_name',
                'users.fio as user_name',
                'users.email as user_email',
                'users.phone as user_phone' // если поле телефона в users называется по-другому, поправь
            )
            ->orderBy('reports.created_at', 'desc');

        // Фильтрация по статусу, если он передан в GET-запросе
        if ($request->filled('status')) {
            $query->where('reports.status', $request->status);
        }

        // Пагинация: по 10 заявок на страницу
        $reports = $query->paginate(10)->withQueryString();

        return view('admin.dashboard', compact('reports'));
    }

        // Обновляем статус
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Новое,Решено,Отклонено'
        ]);

        DB::table('reports')->where('id', $id)->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Статус заявки успешно изменен!');
    }
}
