@extends('layout.layout')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Левая колонка: Информация о пользователе (оставьте как у вас было) -->
        <!-- Левая колонка: Информация о пользователе -->
<div class="col-md-4 mb-4">
    <div class="card shadow-sm border-0 text-center p-4 profile-card">
        <div class="mb-3">
            <!-- Аватарка: теперь мятная, а не синяя -->
            <div class="rounded-circle avatar-circle text-white d-inline-flex align-items-center justify-content-center">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        </div>
        <h4>{{ Auth::user()->name }}</h4>
        <p class="text-muted">{{ Auth::user()->email }}</p>
        
        <!-- Бейдж роли: темно-фиолетовый -->
        <span class="badge role-badge mb-3">
            {{ auth()->user()->role === 'admin' ? 'Администратор' : 'Клиент' }}
        </span>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100">Выйти</button>
        </form>
    </div>
</div>

        <!-- Правая колонка: Заявки -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h3 class="mb-0">Мои заявки</h3>
                </div>
                <div class="card-body">
                    @forelse($bookings as $booking)
                        <div class="card mb-3 border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="mb-0">{{ $booking->service->name ?? 'Услуга удалена' }}</h5>
                                    <span class="badge bg-secondary">{{ $booking->status->name ?? 'Статус неизвестен' }}</span>
                                </div>
                                <p class="text-muted mb-2">
                                    📅 {{ \Carbon\Carbon::parse($booking->booking_date)->format('d.m.Y') }} 
                                    в {{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}
                                </p>
                                @if($booking->comment)
                                    <p class="small text-muted mb-0">Комментарий: {{ $booking->comment }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">У вас пока нет заявок</p>
                            <a href="{{ route('booking') }}" class="btn btn-dark">Оставить заявку</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection