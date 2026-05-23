<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Компьютерный Сервис — Ремонт ПК и Ноутбуков</title>

    <link href="/public/assets/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link href="/public/assets/css/app.css" rel="stylesheet">

</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">


</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
            КОМПЬЮТЕР СЕРВИС
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->role_id === 2)
                        <li class="nav-item">
                            <a class="nav-link text-danger fw-bold" href="{{ route('admin') }}">Админ панель</a>
                        </li>
                    @endif
                @endauth

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Главная</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('catalog') }}">Услуги</a>
                </li>

                <li class="nav-item dropdown">
                    <a id="infoDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        О сервисе
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="infoDropdown">
                        <li><a class="dropdown-item" href="{{ url('/?page=about') }}">О компании</a></li>
                        <li><a class="dropdown-item" href="{{ url('/?page=articles') }}">Полезные статьи</a></li>
                        <li><a class="dropdown-item" href="{{ url('/?page=contacts') }}">Контакты</a></li>
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item me-2">
                    <a class="nav-link fw-bold text-success" href="{{ route('cart') }}">
                        📥 Заявка
                    </a>
                </li>

                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Авторизация') }}</a>
                        </li>
                    @endif

                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Регистрация') }}</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">Профиль</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders') }}">Мои заявки</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
    <footer class="py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-center text-md-start">
                <h5 class="text-white mb-0">КОМПЬЮТЕР СЕРВИС</h5>
            </div>
            <div class="col-md-4 text-center">
                <ul class="list-inline mb-0">
                    <li class="list-inline-item mx-2">
                        <a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Главная</a>
                    </li>
                    <li class="list-inline-item mx-2">
                        <a href="{{ route('catalog') }}" class="text-white-50 text-decoration-none">Услуги</a>
                    </li>
                    <li class="list-inline-item mx-2">
                        <a href="{{ route('cart') }}" class="text-white-50 text-decoration-none">Заявка</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <p class="text-white-50 small mb-0">&copy; {{ date('Y') }} КОМПЬЮТЕР СЕРВИС</p>
            </div>
        </div>
    </div>
</footer>
<a href="tel:+79001234567" class="cyber-call-btn" title="Позвонить менеджеру">
    <i class="bi bi-telephone-fill"></i>
    <span class="cyber-call-text">ПОЗВОНИТЬ МЕНЕДЖЕРУ</span>
</a>

<style>

.cyber-call-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(13, 17, 26, 0.9);
    border: 2px solid #00ff66;
    color: #00ff66;
    padding: 12px 20px;
    border-radius: 50px; /* Закругленная */
    text-decoration: none;
    font-family: 'Share Tech Mono', monospace;
    font-weight: bold;
    box-shadow: 0 0 15px rgba(0, 255, 102, 0.3);
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
}

.cyber-call-btn:hover {
    background: #00ff66;
    color: #0d111a;
    box-shadow: 0 0 25px rgba(0, 255, 102, 0.8);
    transform: scale(1.05);
}

.cyber-call-btn i {
    font-size: 1.5rem;
    animation: pulse-phone 2s infinite;
}

.cyber-call-text {
    display: none;
}

@media (min-width: 768px) {
    .cyber-call-text {
        display: inline-block;
    }
}

@keyframes pulse-phone {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}
</style>
</body>
</html>