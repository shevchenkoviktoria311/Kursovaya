@extends('/layout/layout')

@section('content')
    <!-- Баннер -->
    <div class="text-center py-5 mb-5 hero-banner">
        <div class="container">
            <h1 class="display-4 fw-bold">Профессиональный уход за вашим авто</h1>
            <p class="lead mt-3">Быстро, качественно и с заботой о каждой детали.</p>
            <a href="#services" class="btn btn-light btn-lg mt-3 text-dark fw-bold">Выбрать услугу</a>
        </div>
    </div>

    <!-- Каталог услуг -->
    <div class="container" id="services">
        <h2 class="text-center mb-4">Наши услуги</h2>
        <div class="row">
            
            <!-- Карточка 1 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 service-card">
                    <img src="" class="card-img-top service-img" alt="Мойка кузова">
                    <div class="card-body">
                        <h5 class="card-title">Мойка кузова</h5>
                        <p class="card-text text-muted">Комплексная мойка кузова с использованием профессиональных шампуней.</p>
                        <h4 class="fw-bold service-price">500 ₽</h4>
                        <p class="small text-muted">Длительность: 30 мин.</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <a href="#" class="btn btn-outline-dark w-100">Записаться</a>
                    </div>
                </div>
            </div>

            <!-- Карточка 2 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 service-card">
                    <img src="" class="card-img-top service-img" alt="Химчистка салона">
                    <div class="card-body">
                        <h5 class="card-title">Химчистка салона</h5>
                        <p class="card-text text-muted">Глубокая очистка всех поверхностей салона автомобиля.</p>
                        <h4 class="fw-bold service-price">2500 ₽</h4>
                        <p class="small text-muted">Длительность: 120 мин.</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <a href="#" class="btn btn-outline-dark w-100">Записаться</a>
                    </div>
                </div>
            </div>

            <!-- Карточка 3 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 service-card">
                    <img src="" class="card-img-top service-img" alt="Полировка">
                    <div class="card-body">
                        <h5 class="card-title">Полировка кузова</h5>
                        <p class="card-text text-muted">Восстановление блеска и защита лакокрасочного покрытия.</p>
                        <h4 class="fw-bold service-price">4000 ₽</h4>
                        <p class="small text-muted">Длительность: 180 мин.</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <a href="#" class="btn btn-outline-dark w-100">Записаться</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection