@extends('layouts.app')

@section('title', 'Вход в систему')

@section('content')
<div class="container" style="max-width: 500px; margin: 40px auto;">
    <h1 class="section-title" style="text-align: center;">Вход в личный кабинет</h1>

    <div class="card" style="padding: 30px; background: #fff; border: 1px solid #e8d8ce; border-radius: 8px;">
        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; color: #4a3b32;">Логин</label>
                <input type="text" name="login" class="form-control @error('login') is-invalid @enderror"
                    value="{{ old('login') }}" required autofocus>
                @error('login')
                <span style="color: #c5221f; font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; color: #4a3b32;">Пароль</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                    required>
                @error('password')
                <span style="color: #c5221f; font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Войти</button>
        </form>

        <p style="margin-top: 20px; text-align: center; font-size: 0.9rem; color: #666;">
            Ещё не зарегистрированы? <a href="{{ route('register') }}"
                style="color: #203d5c; text-decoration: none;">Создать аккаунт</a>
        </p>
    </div>
</div>
@endsection
