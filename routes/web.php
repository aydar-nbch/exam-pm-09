<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Report;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Страницы форм (доступны гостям)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Выход из системы (только для авторизованных)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Маршруты для профиля
Route::get('/myreports', [ReportController::class, 'myReports'])->name('reports');

Route::get('/report', [ReportController::class, 'index'])->middleware('auth')->name('report');
Route::post('/report', [ReportController::class, 'store'])->middleware('auth')->name('store');

Route::middleware([AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    // Смена статуса заявки
    Route::patch('/reports/{id}/status', [AdminController::class, 'updateStatus'])->name('reports.status');

});
