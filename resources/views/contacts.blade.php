@extends('/layout/layout')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Контакты</h1>
    
    <div class="row g-4">
        <!-- Левая колонка: Инфо -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100 contact-card">
                <div class="card-body p-4">
                    <h4 class="mb-4">Как нас найти</h4>
                    
                    <div class="mb-3">
                        <strong>Адрес:</strong><br>
                        г. Рубцовск, ул. Ленина, д. 1
                    </div>
                    
                    <div class="mb-3">
                        <strong>Телефон:</strong><br>
                        8-999-000-22-22
                    </div>
                    
                    <div class="mb-3">
                        <strong>✉️ Email:</strong><br>
                        autospa@gmail.com
                    </div>
                    
                    <div class="mb-4">
                        <strong>Режим работы:</strong><br>
                        Ежедневно с 09:00 до 21:00
                    </div>
                    
                    <a href="{{ route('booking') }}" class="btn btn-dark w-100">Записаться онлайн</a>
                </div>
            </div>
        </div>
        
        <!-- Правая колонка: Карта (заглушка) -->
        <div class="col-md-7">
            <div class="map-placeholder rounded shadow h-100 d-flex align-items-center justify-content-center">
                <span class="text-muted">Здесь будет карта</span>
            </div>
        </div>
    </div>
</div>
@endsection