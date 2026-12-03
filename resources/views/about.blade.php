@extends('layout.layout')

@section('title', 'О нас')

@section('content')
<div class="container py-5">
    <div class="about-page">
        @include('partials.back')

        <h1 class="mb-4 text-center">О нас</h1>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 p-4">
                    <h3 class="text-center mb-3">AutoSpa — детейлинг-студия</h3>
                    <p class="mb-3 text-center">
                        Мы занимаемся профессиональным уходом за автомобилями с 2020 года.
                        Наша команда — сертифицированные мастера с опытом работы более 5 лет.
                    </p>

                    <h5 class="mt-4 text-center">Почему выбирают нас:</h5>
                    <ul class="list-unstyled text-center">
                        <li class="mb-2">Используем только премиальные материалы</li>
                        <li class="mb-2">Гарантия качества на все работы</li>
                        <li class="mb-2">Индивидуальный подход к каждому клиенту</li>
                        <li class="mb-2">Удобное расположение и парковка</li>
                    </ul>

                    <h5 class="mt-4 text-center">Наши контакты:</h5>
                    <p class="mb-0 text-center">
                        г. Рубцовск, ул. Ленина, д. 1<br>
                        8-999-000-22-22<br>
                        autospa@gmail.com
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection