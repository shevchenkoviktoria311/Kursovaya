@extends('/layout/layout')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Каталог услуг</h1>

    <!-- ================= КАТЕГОРИЯ 1: МОЙКА ЭКСТЕРЬЕРА ================= -->
    <h2 class="category-title">Мойка экстерьера</h2>
    <div class="row">
        <!-- Экспресс-мойка -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1520340356584-f9917d1eea6f?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Экспресс-мойка">
                <div class="card-body">
                    <h5 class="card-title">Экспресс-мойка кузова</h5>
                    <p class="card-text text-muted small">Быстро смывает грязь без глубокой обработки.</p>
                    <h4 class="fw-bold service-price">350 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Бесконтактная мойка -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Бесконтактная мойка">
                <div class="card-body">
                    <h5 class="card-title">Бесконтактная мойка</h5>
                    <p class="card-text text-muted small">Наносят активную пену, выдерживают, смывают аппаратом высокого давления.</p>
                    <h4 class="fw-bold service-price">500 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Двухфазная мойка -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1552930294-6b595f4c2974?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Двухфазная мойка">
                <div class="card-body">
                    <h5 class="card-title">Двухфазная мойка</h5>
                    <p class="card-text text-muted small">Бесконтактно + ручная мойка с мягкими губками и нанесением консерванта.</p>
                    <h4 class="fw-bold service-price">800 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Мойка дисков -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1607860108855-64acf2078ed9?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Мойка дисков">
                <div class="card-body">
                    <h5 class="card-title">Мойка колёсных дисков и арок</h5>
                    <p class="card-text text-muted small">Очистка дисков, арок и порогов от грязи и реагентов.</p>
                    <h4 class="fw-bold service-price">300 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Чернение шин -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1621929747188-0b4dc28498d2?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Чернение шин">
                <div class="card-body">
                    <h5 class="card-title">Чернение шин</h5>
                    <p class="card-text text-muted small">Нанесение состава для ухоженного вида и защиты от пересыхания.</p>
                    <h4 class="fw-bold service-price">250 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Сушка кузова -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1605618313023-d4d5c1d0b0a8?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Сушка кузова">
                <div class="card-body">
                    <h5 class="card-title">Сушка кузова</h5>
                    <p class="card-text text-muted small">Микрофиброй или турбинной сушкой (воздухом).</p>
                    <h4 class="fw-bold service-price">150 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= КАТЕГОРИЯ 2: ЗАЩИТА И ВОССТАНОВЛЕНИЕ ЛКП ================= -->
    <h2 class="category-title mt-5">Защита и восстановление ЛКП</h2>
    <div class="row">
        <!-- Воск -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1607860108855-64acf2078ed9?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Воск">
                <div class="card-body">
                    <h5 class="card-title">Нанесение воска</h5>
                    <p class="card-text text-muted small">Даёт блеск и временную защиту кузова.</p>
                    <h4 class="fw-bold service-price">600 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Полимерные покрытия -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1552930294-6b595f4c2974?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Полимер">
                <div class="card-body">
                    <h5 class="card-title">Полимерные покрытия</h5>
                    <p class="card-text text-muted small">Кварцевые покрытия и жидкое стекло для долговечной защиты.</p>
                    <h4 class="fw-bold service-price">3000 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Антидождь -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1605618313023-d4d5c1d0b0a8?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Антидождь">
                <div class="card-body">
                    <h5 class="card-title">«Антидождь» на стёкла</h5>
                    <p class="card-text text-muted small">Гидрофобное покрытие, чтобы вода лучше скатывалась.</p>
                    <h4 class="fw-bold service-price">800 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Полировка кузова -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1552930294-6b595f4c2974?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Полировка кузова">
                <div class="card-body">
                    <h5 class="card-title">Полировка кузова</h5>
                    <p class="card-text text-muted small">Убирает мелкие царапины и усиливает блеск.</p>
                    <h4 class="fw-bold service-price">4000 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Полировка фар -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1607860108855-64acf2078ed9?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Полировка фар">
                <div class="card-body">
                    <h5 class="card-title">Полировка фар</h5>
                    <p class="card-text text-muted small">Восстанавливает прозрачность пластика.</p>
                    <h4 class="fw-bold service-price">1500 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= КАТЕГОРИЯ 3: УБОРКА САЛОНА ================= -->
    <h2 class="category-title mt-5">Уборка и уход за салоном</h2>
    <div class="row">
        <!-- Базовая уборка -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Уборка">
                <div class="card-body">
                    <h5 class="card-title">Базовая уборка пылесосом</h5>
                    <p class="card-text text-muted small">Пол, сиденья, багажник, коврики.</p>
                    <h4 class="fw-bold service-price">500 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Химчистка -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Химчистка">
                <div class="card-body">
                    <h5 class="card-title">Химчистка салона</h5>
                    <p class="card-text text-muted small">Глубокая чистка сидений, потолка, ковриков, пола (экстрактором).</p>
                    <h4 class="fw-bold service-price">3500 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Устранение запахов -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1605618313023-d4d5c1d0b0a8?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Озонирование">
                <div class="card-body">
                    <h5 class="card-title">Устранение запахов</h5>
                    <p class="card-text text-muted small">Обработка кондиционера, озонирование, «сухой туман».</p>
                    <h4 class="fw-bold service-price">1200 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= КАТЕГОРИЯ 4: СПЕЦИАЛИЗИРОВАННЫЕ УСЛУГИ ================= -->
    <h2 class="category-title mt-5">Специализированные услуги</h2>
    <div class="row">
        <!-- Мойка двигателя -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1607860108855-64acf2078ed9?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Мойка двигателя">
                <div class="card-body">
                    <h5 class="card-title">Мойка двигателя</h5>
                    <p class="card-text text-muted small">Паром или щадящей химией.</p>
                    <h4 class="fw-bold service-price">1000 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Мойка днища -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1605618313023-d4d5c1d0b0a8?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Мойка днища">
                <div class="card-body">
                    <h5 class="card-title">Мойка днища</h5>
                    <p class="card-text text-muted small">Удаление грязи, соли и реагентов для снижения риска коррозии.</p>
                    <h4 class="fw-bold service-price">800 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
        <!-- Предпродажная подготовка -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0 service-card">
                <img src="https://images.unsplash.com/photo-1552930294-6b595f4c2974?auto=format&fit=crop&w=600&q=80" class="card-img-top service-img" alt="Предпродажная">
                <div class="card-body">
                    <h5 class="card-title">Предпродажная подготовка</h5>
                    <p class="card-text text-muted small">Комплексный уход, чтобы авто выглядело максимально презентабельно.</p>
                    <h4 class="fw-bold service-price">5000 ₽</h4>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('booking') }}" class="btn btn-outline-dark w-100">Записаться</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection