@extends('layout.layout')

@section('title', isset($service) ? 'Редактирование услуги' : 'Новая услуга')

@section('content')
<div class="container py-5">
    @include('partials.back')
    <h1 class="mb-4">{{ isset($service) ? 'Редактирование услуги' : 'Новая услуга' }}</h1>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($service))
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Название *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $service->name ?? '') }}" required>
                        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Категория *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">— Выберите категорию —</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $service->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Описание</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $service->description ?? '') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Цена, ₽ *</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0"
                               value="{{ old('price', $service->price ?? '') }}" required>
                        @error('price')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Длительность, мин * (от 5 до 480)</label>
                        <input type="number" name="duration" class="form-control" min="5" max="480"
                               value="{{ old('duration', $service->duration ?? '') }}" required>
                        @error('duration')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Изображение</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                           {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Услуга активна (показывать в каталоге)</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark">Сохранить</button>
                    <a href="{{ route('admin.services') }}" class="btn btn-outline-secondary">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection