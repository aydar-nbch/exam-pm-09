<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Показать форму входа
    public function showLogin()
    {
        return view('auth.login');
    }

    // Логика Входа
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Вы успешно вошли!');
        }

        return back()->withErrors([
            'login' => 'Неверный логин или пароль.',
        ])->onlyInput('email');
    }

    // Показать форму регистрации
    public function showRegister()
    {
        return view('auth.register');
    }

    // Логика Регистрации
    public function register(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'fio' => 'required|string|max:255',
            'phone' => 'required|string|max:12',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);
        $user->role = 'user';
        $user->save();

        Auth::login($user);

        return redirect('/')->with('success', 'Регистрация прошла успешно!');
    }

    // Логика Выхода
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Вы вышли из системы.');
    }
}
