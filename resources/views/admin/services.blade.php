@extends('layout.layout')

@section('title', 'Услуги — Админка')

@section('content')
<div class="container py-5">
    @include('partials.back')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Управление услугами</h1>
        <a href="{{ route('admin.services.create') }}" class="btn btn-dark">+ Добавить услугу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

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