@extends('/layout/layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 auth-card">
                <div class="card-body p-4 p-md-5">
                    
                    <h2 class="text-center mb-4">Регистрация</h2>
                    <p class="text-center text-muted mb-4">Создайте аккаунт, чтобы оставлять отзывы</p>

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf
                        
                        <!-- Имя -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Имя</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Введите имя" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Логин</label>
                            <input type="text" name="username" placeholder="Введите логин" class="form-control" value="{{ old('username') }}" required>
                            <small class="text-muted">Только латинские буквы и цифры</small>
                            @error('username')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Введите email" required>
                        </div>

                        <!-- Пароль -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Введите пароль" required>
                        </div>

                        <!-- Подтверждение пароля -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Подтвердите пароль</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Повторите пароль" required>
                        </div>

                        <!-- Кнопка -->
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-dark btn-lg">Зарегистрироваться</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Уже есть аккаунт? <a href="{{ route('login') }}" class="auth-link">Войти</a></p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection