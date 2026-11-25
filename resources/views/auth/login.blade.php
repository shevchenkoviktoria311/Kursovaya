@extends('/layout/layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 auth-card">
                <div class="card-body p-4 p-md-5">
                    
                    <h2 class="text-center mb-4">Вход в систему</h2>
                    <p class="text-center text-muted mb-4">Введите свои данные для входа</p>

                    <form action="#" method="POST">
                        @csrf
                        
                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                        </div>

                        <!-- Пароль -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Введите пароль" required>
                        </div>

                        <!-- Кнопка -->
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-dark btn-lg">Войти</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Нет аккаунта? <a href="{{ route('register') }}" class="auth-link">Зарегистрироваться</a></p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection