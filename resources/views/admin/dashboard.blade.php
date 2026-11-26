@extends('layout.layout')

@section('title', 'Админ-панель')

@section('content')
<div class="container py-5 admin-dashboard">
    <h1 class="fw-bold mb-4">Админ-панель</h1>

    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-4">
                <h3 class="stat-number total mb-0">{{ $stats['total_bookings'] }}</h3>
                <small class="text-muted">Всего заявок</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-4">
                <h3 class="stat-number new mb-0">{{ $stats['new_bookings'] }}</h3>
                <small class="text-muted">Новых</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-4">
                <h3 class="stat-number completed mb-0">{{ $stats['completed_bookings'] }}</h3>
                <small class="text-muted">Выполнено</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-4">
                <h3 class="stat-number services mb-0">{{ $stats['total_services'] }}</h3>
                <small class="text-muted">Услуг</small>
            </div>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Заявки</h5>
                    <p class="text-muted small">Просмотр и управление заявками</p>
                    <a href="{{ route('admin.bookings') }}" class="btn btn-primary w-100">Открыть</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Услуги</h5>
                    <p class="text-muted small">Управление каталогом услуг</p>
                    <a href="{{ route('admin.services') }}" class="btn btn-primary w-100">Открыть</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Отзывы</h5>
                    <p class="text-muted small">Модерация отзывов</p>
                    <a href="{{ route('admin.reviews') }}" class="btn btn-primary w-100">Открыть</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection