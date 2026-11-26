@extends('/layout/layout')

@section('content')
<div class="container py-5">
    @include('partials.back')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="card shadow-sm border-0 booking-card">
                <div class="card-body p-4 p-md-5">
                    
                    <h2 class="text-center mb-4">Оставить заявку</h2>
                    <p class="text-center text-muted mb-4">Заполните форму, и мы свяжемся с вами для подтверждения.</p>

                    <!-- Вывод ошибок валидации, если они есть -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf

                        <!-- Имя -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Ваше имя</label>
                            <input type="text" class="form-control" id="name" name="client_name" value="{{ old('client_name') }}" placeholder="Иван Иванов" required>
                        </div>

                        <!-- Телефон -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">Контактный телефон</label>
                            <input type="tel" class="form-control" id="phone" name="client_phone" value="{{ old('client_phone') }}" placeholder="+7 (999) 123-45-67" required>
                        </div>

                        <!-- Email (необязательное поле, но в контроллере оно есть) -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email (необязательно)</label>
                            <input type="email" class="form-control" id="email" name="client_email" value="{{ old('client_email') }}" placeholder="name@example.com">
                        </div>

                        <!-- Выбор услуги (динамический список из базы) -->
                        
                        <div class="mb-3">
    <label class="form-label fw-bold">Выберите услуги *</label>
    
    @foreach($services as $service)
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" 
                   name="service_id[]" 
                   value="{{ $service->id }}" 
                   id="service-{{ $service->id }}"
                   {{ in_array($service->id, old('service_id', [])) ? 'checked' : '' }}>
            <label class="form-check-label" for="service-{{ $service->id }}">
                <strong>{{ $service->name }}</strong> 
                <span class="text-muted">— {{ $service->price }} ₽ ({{ $service->duration }} мин)</span>
            </label>
        </div>
    @endforeach
    
    @error('service_id')
        <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
</div>

                        <!-- Дата и время -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">Дата</label>
                                <input type="date" class="form-control" id="date" name="booking_date" value="{{ old('booking_date') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="time" class="form-label">Время</label>
                                <input type="time" class="form-control" id="time" name="booking_time" value="{{ old('booking_time') }}" required>
                            </div>
                        </div>

                        <!-- Комментарий (тоже есть в контроллере) -->
                        <div class="mb-3">
                            <label for="comment" class="form-label">Комментарий (необязательно)</label>
                            <textarea class="form-control" id="comment" name="comment" rows="2" placeholder="Дополнительные пожелания">{{ old('comment') }}</textarea>
                        </div>

                        <!-- Кнопка -->
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-dark btn-lg">Отправить заявку</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection