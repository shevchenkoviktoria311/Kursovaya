@extends('layout.layout')

@section('title', 'Модерация отзывов')

@section('content')

<style>
    .admin-reviews h1 {
        color: #fff !important;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.8) !important;
        font-weight: 800 !important;
    }
    .admin-reviews .btn-back {
        background-color: #fff !important;
        color: var(--mint-dark) !important;
        border: 2px solid var(--mint) !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    .admin-reviews .btn-back:hover {
        background-color: var(--mint) !important;
        color: #fff !important;
    }
    .admin-reviews .btn-success {
        background-color: #fff !important;
        color: var(--mint-dark) !important;
        border: 2px solid var(--mint) !important;
        font-weight: 700;
    }
    .admin-reviews .btn-success:hover {
        background-color: var(--mint) !important;
        color: #fff !important;
    }
    .admin-reviews .btn-danger {
        background-color: #fff !important;
        color: #dc3545 !important;
        border: 2px solid #dc3545 !important;
        font-weight: 700;
    }
    .admin-reviews .btn-danger:hover {
        background-color: #dc3545 !important;
        color: #fff !important;
    }
    .admin-reviews .alert-success {
        background-color: rgba(255, 255, 255, 0.95) !important;
        border: 2px solid var(--mint) !important;
        color: var(--mint-dark) !important;
        font-weight: 600;
    }
    .admin-reviews .table {
        background-color: rgba(255, 255, 255, 0.92) !important;
        border-radius: 12px;
    }
</style>

<div class="container py-5 admin-reviews">
    @include('partials.back')
    <h1 class="fw-bold mb-4">Модерация отзывов</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Автор</th>
                        <th>Услуга</th>
                        <th>Оценка</th>
                        <th>Текст</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>{{ $review->user->name ?? 'Гость' }}</td>
                            <td>{{ $review->service->name ?? '—' }}</td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="text-warning">{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </td>
                            <td>{{ Str::limit($review->text, 50) }}</td>
                            <td>
                                @if($review->is_approved)
                                    <span class="badge bg-success">Опубликован</span>
                                @else
                                    <span class="badge bg-warning">На модерации</span>
                                @endif
                            </td>
                            <td>
                                @if(!$review->is_approved)
                                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">Одобрить</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.reviews.delete', $review) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('Удалить отзыв?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Отзывов нет</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>
@endsection