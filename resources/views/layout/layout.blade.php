<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])    
    <title>AutoSpa</title>
</head>
<body>
    <div class="wrp">
        
        <header class="custom-header">
            <div class="container d-flex justify-content-between align-items-center py-3">
                
                <a href="{{ route('home') }}" class="logo-link">
                    <h1 class="m-0 fs-2 fw-bold">AutoSpa</h1>
                </a>
                
                <div class="d-flex align-items-center gap-4">
                    
                    <div class="text-end lh-sm">
                        <p class="m-0 small text-light opacity-75">Свяжитесь с нами:</p>
                        <p class="m-0 fw-bold fs-5">8-999-000-22-22</p>
                        <p class="m-0 small text-light opacity-75">autospa@gmail.com</p>
                    </div>
                    
                    @auth
                        <a href="{{ route('profile') }}" class="btn btn-outline-light me-2">
                            {{ Auth::user()->name }}
                        </a>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">Выйти</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Войти</a>
                        
                    @endauth
                    
                </div>
            </div>
        </header>

        <nav class="navbar navbar-expand-lg custom-nav">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="navbar-nav mx-auto gap-3">
                        <a class="nav-link text-white" href="{{ route('home') }}">Главная</a>
                        <a class="nav-link text-white" href="{{ route('services') }}">Услуги</a>
                        <a class="nav-link text-white" href="{{ route('promotions') }}">Акции</a>
                        <a class="nav-link text-white" href="{{ route('booking') }}">Оставить заявку</a>
                        <a class="nav-link text-white" href="{{ route('about') }}">О нас</a>
                        <a class="nav-link text-white" href="{{ route('contacts') }}">Контакты</a>
                    </div>
                </div>
            </div>
        </nav>

<main class="py-4">
    <div class="container">

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                <strong class="d-block mb-2">Проверьте правильность заполнения формы:</strong>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</main>

        <footer class="custom-footer">
            <div class="container text-center">
                <p class="m-0">© 2026 AutoSpa. Все права защищены</p>
                <p class="m-0 small">Телефон: 8-999-000-22-22</p>
            </div>
        </footer>
        
    </div>

    <!-- JS Bootstrap (нужен для работы мобильного меню) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>