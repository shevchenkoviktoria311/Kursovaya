@extends('layout.layout')

@section('title', 'Модерация отзывов')

@section('content')
<div class="container py-5">
    @include('partials.back')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Модерация отзывов</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">← В админку</a>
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