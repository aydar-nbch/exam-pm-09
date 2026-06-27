<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Отображение главной страницы
     */
    public function index()
    {
        // Собираем быструю статистику
        $counts = [
            'reports'  => DB::table('reports')->where('status', 'Решено')->count(),
        ];

        return view('home', compact('counts'));
    }
}
