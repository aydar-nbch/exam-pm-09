@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="container" style="max-width: 500px; margin: 40px auto;">
    <h1 class="section-title" style="text-align: center;">Регистрация</h1>

    <div class="card" style="padding: 30px; background: #fff; border: 1px solid #e8d8ce; border-radius: 8px;">
        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; color: #4a3b32;">Ваши ФИО</label>
                <input type="text" name="fio" class="form-control @error('fio') is-invalid @enderror" value="{{ old('fio') }}" required autofocus>
                @error('fio')
                    <span style="color: #c5221f; font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; color: #4a3b32;">Логин</label>
                <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" value="{{ old('login') }}"
                    required autofocus>
                @error('fio')
                <span style="color: #c5221f; font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; color: #4a3b32;">Электронная почта</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')
                    <span style="color: #c5221f; font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; color: #4a3b32;">Телефон в формате +7</label>
                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone') }}" required>
                @error('email')
                <span style="color: #c5221f; font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; color: #4a3b32;">Пароль</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <span style="color: #c5221f; font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display:block; margin-bottom: 5px; color: #4a3b32;">Подтверждение пароля</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Зарегистрироваться</button>
        </form>

        <p style="margin-top: 20px; text-align: center; font-size: 0.9rem; color: #666;">
            Уже есть аккаунт? <a href="{{ route('login') }}" style="color: #203d5c; text-decoration: none;">Войти</a>
        </p>
    </div>
</div>
@endsection
