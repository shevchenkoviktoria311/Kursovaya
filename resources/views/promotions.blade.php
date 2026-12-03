@extends('/layout/layout')

@section('content')

<style>
    .promotions-page h1 {
        color: #fff !important;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.8) !important;
        font-weight: 800 !important;
    }
    .promotions-page .promo-card {
        background-color: rgba(255, 255, 255, 0.92) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.7);
    }
    .promotions-page .promo-card h3 {
        color: var(--mint-dark) !important;
        text-shadow: none !important;
    }
    .promotions-page .promo-card p {
        color: #1F2937 !important;
        text-shadow: none !important;
    }
    .promotions-page .btn-dark {
        background-color: var(--mint) !important;
        color: #fff !important;
        border: 2px solid var(--mint) !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    .promotions-page .btn-dark:hover {
        background-color: var(--mint-dark) !important;
        border-color: var(--mint-dark) !important;
    }
</style>

<div class="container py-5">
    <div class="promotions-page">
        <h1 class="text-center mb-5 fw-bold">Акции и спецпредложения</h1>

        <div class="row justify-content-center">
            <div class="col-md-10">
                
                <!-- Акция 1 -->
                <div class="card border-0 shadow-sm mb-4 promo-card">
                    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <div>
                            <h3 class="fw-bold mb-2">-20% на первую мойку</h3>
                            <p class="mb-0">Скидка для всех новых клиентов при онлайн-записи через сайт.</p>
                        </div>
                        <a href="{{ route('booking') }}" class="btn btn-dark mt-3 mt-md-0">Воспользоваться</a>
                    </div>
                </div>

                <!-- Акция 2 -->
                <div class="card border-0 shadow-sm mb-4 promo-card">
                    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <div>
                            <h3 class="fw-bold mb-2">Комплекс "Всё включено"</h3>
                            <p class="mb-0">Мойка кузова + Химчистка салона всего за 2500 ₽ (вместо 3000 ₽).</p>
                        </div>
                        <a href="{{ route('booking') }}" class="btn btn-dark mt-3 mt-md-0">Воспользоваться</a>
                    </div>
                </div>

                <!-- Акция 3 -->
                <div class="card border-0 shadow-sm mb-4 promo-card">
                    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <div>
                            <h3 class="fw-bold mb-2">Приведи друга</h3>
                            <p class="mb-0">Получите скидку 15% на следующую услугу за каждого приведенного друга.</p>
                        </div>
                        <a href="{{ route('booking') }}" class="btn btn-dark mt-3 mt-md-0">Воспользоваться</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection