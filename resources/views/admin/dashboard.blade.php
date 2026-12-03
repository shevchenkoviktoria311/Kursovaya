@extends('layout.layout')

@section('title', 'Панель Администратора')

@section('content')
<div class="container py-5">

    <h1 class="text-center fw-bold mb-5 section-title-light">Панель Администратора</h1>

    <!-- Статистика -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card text-center p-4 h-100">
                <h2 class="fw-bold mb-1">{{ $stats['total_bookings'] }}</h2>
                <p class="text-muted mb-0">Всего заявок</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-4 h-100">
                <h2 class="fw-bold mb-1">{{ $stats['new_bookings'] }}</h2>
                <p class="text-muted mb-0">Новых</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-4 h-100">
                <h2 class="fw-bold mb-1">{{ $stats['completed_bookings'] }}</h2>
                <p class="text-muted mb-0">Выполнено</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-4 h-100">
                <h2 class="fw-bold mb-1">{{ $stats['total_services'] }}</h2>
                <p class="text-muted mb-0">Услуг</p>
            </div>
        </div>
    </div>

    <!-- Разделы -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4 h-100 text-center">
                <h4 class="fw-bold">Заявки</h4>
                <p class="text-muted">Просмотр и управление заявками</p>
                <a href="{{ route('admin.bookings') }}" class="btn btn-dark mt-auto">Открыть</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100 text-center">
                <h4 class="fw-bold">Услуги</h4>
                <p class="text-muted">Управление каталогом услуг</p>
                <a href="{{ route('admin.services') }}" class="btn btn-dark mt-auto">Открыть</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100 text-center">
                <h4 class="fw-bold">Отзывы</h4>
                <p class="text-muted">Модерация отзывов</p>
                <a href="{{ route('admin.reviews') }}" class="btn btn-dark mt-auto">Открыть</a>
            </div>
        </div>
    </div>

</div>
@endsection