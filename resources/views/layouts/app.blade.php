<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Нарушениям.Нет')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="main-header">
        <div class="container header-wrapper">
            <div class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="logo">
            </div>

            <input type="checkbox" id="burger-toggle" class="burger-checkbox">
            <label for="burger-toggle" class="burger-btn">
                <span></span>
            </label>

            <div class="menu-responsive-wrapper">
                <nav class="nav-menu">
                    <a href="{{ route('home') }}">Главная</a>
                    <a href="{{ route('report')}}">Подать заявление</a>
                </nav>
                <div class="nav-menu auth-menu">
                    @auth
                    @if(auth()->user()->role == 'admin')
                    <a href="{{route('admin.dashboard')}}" class="nav-admin">Админ-панель</a>
                    @endif
                    <a href="{{ route('reports') }}">Мои заявления</a>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">Выйти</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}">Вход</a>
                    <a href="{{ route('register') }}">Регистрация</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="main-footer">
        <div class="container">
            @if(isset($counts['reports']))
            <p>Мы помогаем. На данный момент количество решённых проблем: {{ $counts['reports'] }}</p>
            @endif
        </div>
    </footer>

</body>

</html>
