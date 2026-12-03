@extends('layout.layout')

@section('title', 'Каталог услуг')

@section('content')

<div class="container py-5 admin-services">
    <h1 class="text-center mb-5 fw-bold page-title-light">Каталог услуг</h1>

    @foreach($categories as $category)
        @if($category->services->count() > 0)
        <div class="mb-5">
            <h2 class="category-title page-title-light">{{ $category->name }}</h2>

            <div class="row g-4">
                @foreach($category->services as $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="card service-card h-100">
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}"
                                     class="service-img"
                                     alt="{{ $service->name }}">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-bold mb-2">{{ $service->name }}</h5>
                                @if($service->description)
                                    <p class="text-muted mb-3 flex-grow-1">{{ $service->description }}</p>
                                @endif
                                <p class="service-price mb-3">{{ number_format($service->price, 0, ',', ' ') }} ₽</p>
                                <a href="{{ route('booking', ['service_id' => $service->id]) }}"
                                   class="btn btn-outline-dark w-100">
                                    Записаться
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    @endforeach

    @if($categories->every(fn($c) => $c->services->isEmpty()))
        <div class="text-center py-5">
            <p class="text-muted fs-5">Услуги пока не добавлены</p>
        </div>
    @endif
</div>

@endsection