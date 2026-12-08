@extends('layout.layout')

@section('title', 'Личный кабинет')

@section('content')
<div class="container py-5">
    @include('partials.back')

    <div class="row">
        <!-- Левая колонка: Информация о пользователе -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 text-center p-4 profile-card">
                <div class="mb-3">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                             alt="{{ Auth::user()->name }}"
                             class="rounded-circle shadow-sm"
                             style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-dark text-white d-inline-flex align-items-center justify-content-center shadow-sm"
                             style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: bold;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <h4>{{ Auth::user()->name }}</h4>
                <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                @if(Auth::user()->username)
                    <p class="text-muted small mb-3">{{ Auth::user()->username }}</p>
                @endif

                <span class="badge badge-turquoise mb-3 px-3 py-2">
                    {{ auth()->user()->role === 'admin' ? 'Администратор' : 'Клиент' }}
                </span>

                @if(session('success'))
                    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                @endif

                <!-- Загрузка аватара -->
                <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" class="mb-2">
                    @csrf
                    <label class="btn btn-outline-dark btn-sm w-100">
                        📷 Загрузить фото
                        <input type="file" name="avatar" accept="image/*" style="display:none"
                               onchange="this.form.submit()">
                    </label>
                </form>

                @if(Auth::user()->avatar)
                    <form action="{{ route('profile.avatar.delete') }}" method="POST" class="mb-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Удалить фото</button>
                    </form>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100">Выйти</button>
                </form>
            </div>
        </div>

        <!-- Правая колонка: Заявки -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-transparent border-0 pt-4 pb-0">
                    <h3 class="mb-0">Мои заявки</h3>
                </div>
                <div class="card-body">
                    @forelse($bookings as $booking)
                        <div class="card mb-3 border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        @foreach($booking->service as $service)
                                            <h5 class="mb-1">{{ $service->name }}</h5>
                                        @endforeach
                                    </div>
                                    @php
                                        $statusColors = [
                                            'Новая' => 'bg-info',
                                            'Подтверждена' => 'bg-success',
                                            'В работе' => 'bg-warning text-dark',
                                            'Выполнена' => 'bg-success',
                                            'Отменена' => 'bg-danger',
                                        ];
                                        $color = $statusColors[$booking->status->name] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $color }} ms-2">{{ $booking->status->name ?? 'Статус неизвестен' }}</span>
                                </div>
                                <p class="text-muted mb-2">
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d.m.Y') }}
                                    в {{ $booking->booking_time }}
                                </p>
                                @if($booking->comment)
                                    <p class="small text-muted mb-0">Комментарий: {{ $booking->comment }}</p>
                                @endif

                                {{-- ===== ФОРМА ОТЗЫВА (только для выполненных заявок) ===== --}}
                                @if($booking->status->name === 'Выполнена')
                                    @php
                                        $hasReview = \App\Models\Review::where('user_id', auth()->id())
                                            ->where('booking_id', $booking->id)
                                            ->exists();
                                    @endphp

                                    @if(!$hasReview)
                                        <form action="{{ route('reviews.store') }}" method="POST" class="mt-3 pt-3 border-top">
                                            @csrf
                                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                                            <h6 class="mb-2">Оставить отзыв об услуге:</h6>

                                            <div class="mb-2">
                                                <label class="form-label small">Оценка</label>
                                                <select name="rating" class="form-select form-select-sm" required>
                                                    <option value="5">★★★★★ — Отлично</option>
                                                    <option value="4">★★★★☆ — Хорошо</option>
                                                    <option value="3">★★★☆☆ — Нормально</option>
                                                    <option value="2">★★☆☆☆ — Плохо</option>
                                                    <option value="1">★☆☆☆☆ — Ужасно</option>
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label small">Текст отзыва</label>
                                                <textarea name="text" class="form-control form-control-sm" rows="2" required></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-dark btn-sm">Отправить отзыв</button>
                                        </form>
                                    @else
                                        <p class="text-success small mt-2 mb-0">✓ Вы уже оставили отзыв</p>
                                    @endif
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