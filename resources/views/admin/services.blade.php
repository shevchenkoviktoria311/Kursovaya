@extends('layout.layout')

@section('title', 'Услуги — Админка')

@section('content')

<style>
    .admin-services h1 {
        color: #fff !important;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.8) !important;
        font-weight: 800 !important;
    }
    .admin-services .btn-back {
        background-color: #fff !important;
        color: var(--mint-dark) !important;
        border: 2px solid var(--mint) !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    .admin-services .btn-back:hover {
        background-color: var(--mint) !important;
        color: #fff !important;
    }
    .admin-services label,
    .admin-services .form-label {
        color: #fff !important;
        text-shadow: 0 1px 6px rgba(0, 0, 0, 0.7) !important;
        font-weight: 600;
    }
    .admin-services .form-control,
    .admin-services .form-select {
        background-color: rgba(255, 255, 255, 0.95) !important;
        color: #1F2937 !important;
    }
    .admin-services .btn-dark {
        background-color: #fff !important;
        color: var(--mint-dark) !important;
        border: 2px solid var(--mint) !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    .admin-services .btn-dark:hover {
        background-color: var(--mint) !important;
        color: #fff !important;
    }
    .admin-services .btn-outline-secondary {
        background-color: #fff !important;
        color: #6c757d !important;
        border: 2px solid #6c757d !important;
        font-weight: 700;
    }
    .admin-services .btn-outline-secondary:hover {
        background-color: #6c757d !important;
        color: #fff !important;
    }
    .admin-services .alert-success {
        background-color: rgba(255, 255, 255, 0.95) !important;
        border: 2px solid var(--mint) !important;
        color: var(--mint-dark) !important;
        font-weight: 600;
    }
    .admin-services .table {
        background-color: rgba(255, 255, 255, 0.92) !important;
        border-radius: 12px;
    }
    .admin-services .btn-outline-primary {
        background-color: #fff !important;
        color: var(--mint-dark) !important;
        border: 2px solid var(--mint) !important;
        font-weight: 700;
    }
    .admin-services .btn-outline-primary:hover {
        background-color: var(--mint) !important;
        color: #fff !important;
    }
    .admin-services .btn-outline-danger {
        background-color: #fff !important;
        color: #dc3545 !important;
        border: 2px solid #dc3545 !important;
        font-weight: 700;
    }
    .admin-services .btn-outline-danger:hover {
        background-color: #dc3545 !important;
        color: #fff !important;
    }
</style>

<div class="container py-5 admin-services">
    @include('partials.back')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Управление услугами</h1>
        <a href="{{ route('admin.services.create') }}" class="btn btn-dark">+ Добавить услугу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.services') }}" class="mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted">Поиск по названию</label>
            <input type="text" name="search" class="form-control"
                   value="{{ request('search') }}" placeholder="Название услуги">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted">Категория</label>
            <select name="category_id" class="form-select">
                <option value="">Все категории</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted">Статус</label>
            <select name="status" class="form-select">
                <option value="">Любой</option>
                <option value="active" @selected(request('status') == 'active')>Активные</option>
                <option value="hidden" @selected(request('status') == 'hidden')>Скрытые</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark flex-grow-1">Фильтр</button>
            <a href="{{ route('admin.services') }}" class="btn btn-outline-secondary">✕</a>
        </div>
    </div>
</form>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Изображение</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Длительность</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>
                                @if($service->image)
                                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" width="60" height="40" style="object-fit:cover; border-radius:4px;">
                                @else
                                    <span class="text-muted small">нет фото</span>
                                @endif
                            </td>
                            <td><strong>{{ $service->name }}</strong></td>
                            <td>{{ $service->category->name ?? '—' }}</td>
                            <td>{{ $service->price }} ₽</td>
                            <td>{{ $service->duration }} мин</td>
                            <td>
                                @if($service->is_active)
                                    <span class="badge bg-success">Активна</span>
                                @else
                                    <span class="badge bg-secondary">Скрыта</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary">Редактировать</a>
                                <form action="{{ route('admin.services.delete', $service) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('Удалить услугу «{{ $service->name }}»?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Услуг нет</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection