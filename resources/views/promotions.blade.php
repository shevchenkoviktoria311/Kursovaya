@extends('/layout/layout')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Акции и спецпредложения</h1>

    <div class="row justify-content-center">
        <div class="col-md-10">
            
            <!-- Акция 1 -->
            <div class="card border-0 shadow-sm mb-4 promo-card">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div>
                        <h3 class="fw-bold text-primary mb-2">-20% на первую мойку</h3>
                        <p class="text-muted mb-0">Скидка для всех новых клиентов при онлайн-записи через сайт.</p>
                    </div>
                    <a href="{{ route('booking') }}" class="btn btn-dark mt-3 mt-md-0">Воспользоваться</a>
                </div>
            </div>

            <!-- Акция 2 -->
            <div class="card border-0 shadow-sm mb-4 promo-card">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div>
                        <h3 class="fw-bold text-primary mb-2">Комплекс "Всё включено"</h3>
                        <p class="text-muted mb-0">Мойка кузова + Химчистка салона всего за 2500 ₽ (вместо 3000 ₽).</p>
                    </div>
                    <a href="{{ route('booking') }}" class="btn btn-dark mt-3 mt-md-0">Воспользоваться</a>
                </div>
            </div>

            <!-- Акция 3 -->
            <div class="card border-0 shadow-sm mb-4 promo-card">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div>
                        <h3 class="fw-bold text-primary mb-2">Приведи друга</h3>
                        <p class="text-muted mb-0">Получите скидку 15% на следующую услугу за каждого приведенного друга.</p>
                    </div>
                    <a href="{{ route('booking') }}" class="btn btn-dark mt-3 mt-md-0">Воспользоваться</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection