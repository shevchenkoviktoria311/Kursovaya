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

                        <div class="mb-3">
                            <label for="name" class="form-label">Имя</label>
                            <input type="text" class="form-control" id="name" name="client_name" value="{{ old('client_name') }}" placeholder="Введите имя" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Номер телефона</label>
                            <input type="tel" class="form-control" id="phone" name="client_phone" value="{{ old('client_phone') }}" placeholder="Введите номер телефона" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email (необязательно)</label>
                            <input type="email" class="form-control" id="email" name="client_email" value="{{ old('client_email') }}" placeholder="Введите email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Выберите услуги *</label>
                            
                            @foreach($services as $service)
                                <div class="form-check mb-2">
                                    <input class="form-check-input service-checkbox" type="checkbox"
                                       name="service_id[]"
                                       value="{{ $service->id }}"
                                       data-price="{{ $service->price }}"
                                       data-duration="{{ $service->duration }}"
                                       id="service-{{ $service->id }}"
                                       {{ in_array($service->id, old('service_id', $selectedServiceId ? [$selectedServiceId] : [])) ? 'checked' : '' }}>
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

                        <!-- Блок итога -->
                        <div class="alert alert-info d-flex justify-content-between align-items-center mb-3" id="booking-summary" style="display: none;">
                            <div>
                                <strong>Итого:</strong> <span id="total-price">0</span> ₽
                            </div>
                            <div>
                                <strong>Время:</strong> <span id="total-duration">0</span> мин
                            </div>
                        </div>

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

                        <div class="mb-3">
                            <label for="comment" class="form-label">Комментарий (необязательно)</label>
                            <textarea class="form-control" id="comment" name="comment" rows="2" placeholder="Дополнительные пожелания">{{ old('comment') }}</textarea>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-dark btn-lg">Отправить заявку</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.service-checkbox');
    const summaryBlock = document.getElementById('booking-summary');
    const totalPriceEl = document.getElementById('total-price');
    const totalDurationEl = document.getElementById('total-duration');

    function updateSummary() {
        let totalPrice = 0;
        let totalDuration = 0;
        let hasChecked = false;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                hasChecked = true;
                totalPrice += parseFloat(cb.dataset.price);
                totalDuration += parseInt(cb.dataset.duration);
            }
        });

        if (hasChecked) {
            summaryBlock.style.display = 'flex';
            totalPriceEl.textContent = totalPrice.toFixed(2);
            totalDurationEl.textContent = totalDuration;
        } else {
            summaryBlock.style.display = 'none';
        }
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateSummary);
    });

    // Считаем при загрузке (если чекбоксы были отмечены после валидации)
    updateSummary();
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.querySelector('input[name="client_phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            // Если начинается с 7 или 8 — убираем первую цифру
            if (value.startsWith('7') || value.startsWith('8')) {
                value = value.substring(1);
            }
            
            // Ограничиваем 10 цифрами
            value = value.substring(0, 10);
            
            // Форматируем
            let formatted = '8';
            if (value.length > 0) formatted += ' (' + value.substring(0, 3);
            if (value.length >= 3) formatted += ') ' + value.substring(3, 6);
            if (value.length >= 6) formatted += '-' + value.substring(6, 8);
            if (value.length >= 8) formatted += '-' + value.substring(8, 10);
            
            e.target.value = formatted;
        });
        
        // Устанавливаем начальное значение
        if (!phoneInput.value) {
            phoneInput.value = '8';
        }
    }
});
</script>

@endsection