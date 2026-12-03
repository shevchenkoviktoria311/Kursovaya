@extends('layout.layout')

@section('title', 'AutoSpa — Профессиональный уход за вашим авто')

@section('content')

<!-- Hero-баннер -->
<div class="hero-banner text-center">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">Профессиональный уход за вашим авто</h1>
        <p class="lead mb-4" style="font-size: 1.3rem;">Быстро, качественно и с заботой о каждой детали</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('booking') }}" class="btn btn-light btn-lg px-5">Записаться онлайн</a>
            <a href="{{ route('services') }}" class="btn btn-outline-light btn-lg px-5">Смотреть услуги</a>
        </div>
    </div>
</div>

<!-- Преимущества -->
<div class="container py-5">
    <h2 class="text-center mb-5 fw-bold section-title-light">Почему выбирают нас</h2>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card advantage-card text-center p-4 h-100">
                <div class="mb-3" style="font-size: 3rem;"></div>
                <h5 class="fw-bold">Быстро</h5>
                <p class="text-muted mb-0">Экспресс-мойка от 30 минут. Ценим ваше время.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card advantage-card text-center p-4 h-100">
                <div class="mb-3" style="font-size: 3rem;"></div>
                <h5 class="fw-bold">Качественно</h5>
                <p class="text-muted mb-0">Профессиональная химия и оборудование.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card advantage-card text-center p-4 h-100">
                <div class="mb-3" style="font-size: 3rem;"></div>
                <h5 class="fw-bold">Удобно</h5>
                <p class="text-muted mb-0">Запись онлайн 24/7 без звонков и ожидания.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card advantage-card text-center p-4 h-100">
                <div class="mb-3" style="font-size: 3rem;"></div>
                <h5 class="fw-bold">Надёжно</h5>
                <p class="text-muted mb-0">Более 500 довольных клиентов за год работы.</p>
            </div>
        </div>
    </div>
</div>

<!-- О нас и Контакты -->
<div class="container py-5">
    <div class="row g-4">
        <!-- Левая колонка: О нашей автомойке -->
        <div class="col-md-7">
            <div class="card info-card p-4 h-100">
                <h2 class="fw-bold mb-4">О нашей автомойке</h2>
                <p class="mb-3">
                    <strong>AutoSpa</strong> — это современная автомойка в Рубцовске, где мы заботимся о вашем автомобиле как о своём. 
                    Мы используем только профессиональную косметику и оборудование ведущих мировых брендов.
                </p>
                <p class="mb-3">
                    Наша команда — это опытные мастера, которые знают все тонкости ухода за автомобилями любых марок. 
                    Мы предлагаем полный спектр услуг: от экспресс-мойки до комплексной полировки кузова.
                </p>
                <ul class="list-unstyled mb-4">
                    <li class="mb-2">✓ Работаем ежедневно с 9:00 до 21:00</li>
                    <li class="mb-2">✓ Без выходных и праздников</li>
                    <li class="mb-2">✓ Гарантия качества на все услуги</li>
                    <li class="mb-2">✓ Удобная парковка и зона ожидания</li>
                </ul>
                <a href="{{ route('about') }}" class="btn btn-dark">Узнать больше</a>
            </div>
        </div>

        <!-- Правая колонка: Контакты + Как нас найти -->
        <div class="col-md-5">
            <div class="card info-card p-4 mb-4">
                <h4 class="fw-bold mb-3">Наши контакты</h4>
                <p class="mb-2"><strong>Адрес:</strong> г. Рубцовск, ул. Ленина, д. 1</p>
                <p class="mb-2"><strong>Телефон:</strong> <a href="tel:89990002222" class="auth-link">8-999-000-22-22</a></p>
                <p class="mb-2"><strong>Email:</strong> <a href="mailto:autospa@gmail.com" class="auth-link">autospa@gmail.com</a></p>
                <p class="mb-0"><strong>Режим работы:</strong> Ежедневно 9:00–21:00</p>
            </div>

            <div class="card info-card p-4">
                <h4 class="fw-bold mb-3">Как нас найти</h4>
                <p class="mb-2">Мы находимся в центре Рубцовска</p>
                <p class="mb-2">Удобный подъезд и парковка</p>
                <p class="mb-2">Остановка общественного транспорта рядом</p>
                <a href="https://yandex.ru/maps/?text=Рубцовск+ул+Ленина+1" 
                   target="_blank" 
                   class="btn btn-outline-info btn-sm mt-2">
                    Открыть на карте
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Отзывы -->
@php
    $reviews = \App\Models\Review::where('is_approved', true)
        ->with(['user', 'service'])
        ->latest()
        ->take(3)
        ->get();
@endphp

@if($reviews->count() > 0)
<div class="container py-5">
    <h2 class="text-center mb-5 fw-bold section-title-light">Отзывы наших клиентов</h2>
    <div class="row g-4">
        @foreach($reviews as $review)
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="text-warning">{{ $i <= $review->rating ? '★' : '☆' }}</span>
                        @endfor
                    </div>
                    <p class="mb-3 fst-italic">"{{ $review->text }}"</p>
                    <div class="mt-auto">
                        <strong>{{ $review->user->name ?? 'Клиент' }}</strong>
                        @if($review->service)
                            <br><small class="text-muted">{{ $review->service->name }}</small>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- CTA-блок -->
<!-- CTA-блок -->
<!-- CTA-блок -->
<div class="container py-5">
    <div class="card cta-light text-center p-5" style="background: linear-gradient(135deg, rgba(20, 184, 166, 0.15), rgba(109, 40, 217, 0.15));">
        <h2 class="fw-bold mb-3">Готовы записаться?</h2>
        <p class="lead mb-4">Заполните форму онлайн и мы свяжемся с вами для подтверждения</p>
        <a href="{{ route('booking') }}" class="btn btn-dark btn-lg px-5">Оставить заявку</a>
    </div>
</div>

@endsection