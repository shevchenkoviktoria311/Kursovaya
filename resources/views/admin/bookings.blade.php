@extends('layout.layout')

@section('title', 'Управление заявками')

@section('content')

<style>
    .admin-bookings h1 {
        color: #fff !important;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.8) !important;
        font-weight: 800 !important;
    }
    .admin-bookings .btn-back {
        background-color: #fff !important;
        color: var(--mint-dark) !important;
        border: 2px solid var(--mint) !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    .admin-bookings .btn-back:hover {
        background-color: var(--mint) !important;
        color: #fff !important;
    }
    .admin-bookings label,
    .admin-bookings .form-label {
        color: #fff !important;
        text-shadow: 0 1px 6px rgba(0, 0, 0, 0.7) !important;
        font-weight: 600;
    }
    .admin-bookings .form-control,
    .admin-bookings .form-select {
        background-color: rgba(255, 255, 255, 0.95) !important;
        color: #1F2937 !important;
    }
    .admin-bookings .btn-dark {
        background-color: #fff !important;
        color: var(--mint-dark) !important;
        border: 2px solid var(--mint) !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    .admin-bookings .btn-dark:hover {
        background-color: var(--mint) !important;
        color: #fff !important;
    }
    .admin-bookings .alert-success {
        background-color: rgba(255, 255, 255, 0.95) !important;
        border: 2px solid var(--mint) !important;
        color: var(--mint-dark) !important;
        font-weight: 600;
    }
    .admin-bookings .table {
        background-color: rgba(255, 255, 255, 0.92) !important;
        border-radius: 12px;
    }
</style>

<div class="container py-5 admin-bookings">
    @include('partials.back')
    <h1 class="fw-bold mb-4">Управление заявками</h1>

    <!-- Блок фильтров -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('admin.bookings') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Поиск по имени или телефону</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Иван...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Фильтр по статусу</label>
                    <select name="status_id" class="form-select">
                        <option value="">Все статусы</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-dark w-100">Применить</button>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Клиент</th>
                        <th>Услуги</th>
                        <th>Дата/Время</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>
                                <strong>{{ $booking->client_name }}</strong><br>
                                <small class="text-muted">{{ $booking->client_phone }}</small>
                            </td>
                            <td>
                                @foreach($booking->service as $service)
                                    <span class="badge bg-light text-dark border d-block mb-1">{{ $service->name }}</span>
                                @endforeach
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d.m.Y') }}<br>
                                <small class="text-muted">{{ $booking->booking_time }}</small>
                            </td>
                            <td>
                                @php
                                    $statusClass = match($booking->status->name ?? '') {
                                        'Новая' => 'status-new',
                                        'Подтверждена' => 'status-confirmed',
                                        'Выполнена' => 'status-done',
                                        'Отменена' => 'status-cancelled',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ $booking->status->name ?? 'Нет' }}</span>
                            </td>
                            <td>
                                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_id" class="form-select form-select-sm" style="width: 130px;">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->id }}" {{ $booking->status_id == $status->id ? 'selected' : '' }}>
                                                {{ $status->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark">OK</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Заявок не найдено</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="mt-3">
                {{ $bookings->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection