@extends('layout.layout')

@section('title', 'Личный кабинет')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Левая колонка: профиль -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px; font-size: 40px;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                    <h4 class="fw-bold">{{ Auth::user()->name }}</h4>
                    <p class="text-muted">{{ Auth::user()->email }}</p>
                    <span class="badge bg-primary">Клиент</span>
                    
                    <hr>
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100">Выйти</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Правая колонка: история заявок -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h4 class="mb-0 fw-bold">Мои заявки</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <p class="text-muted">Здесь будет отображаться история ваших заявок.</p>
                    
                    <!-- Заглушка, пока нет заявок -->
                    <div class="text-center py-4">
                        <p class="text-muted">У вас пока нет заявок</p>
                        <a href="{{ route('booking') }}" class="btn btn-primary">Оставить заявку</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection