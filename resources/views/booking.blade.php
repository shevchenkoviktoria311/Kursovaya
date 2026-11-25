@extends('/layout/layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="card shadow-sm border-0 booking-card">
                <div class="card-body p-4 p-md-5">
                    
                    <h2 class="text-center mb-4">Оставить заявку</h2>
                    <p class="text-center text-muted mb-4">Заполните форму, и мы свяжемся с вами для подтверждения.</p>

                    <form action="{{ route('booking.store') }}" method="POST">
                        <!-- Имя -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Ваше имя</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Иван Иванов" required>
                        </div>

                        <!-- Телефон -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">Контактный телефон</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="+7 (999) 123-45-67" required>
                        </div>

                        <!-- Выбор услуги -->
                        <div class="mb-3">
                            <label for="service" class="form-label">Выберите услугу</label>
                            <select class="form-select" id="service" name="service" required>
                                <option value="" disabled selected>Выберите из списка...</option>
                                <option value="1">Мойка кузова - 500 ₽</option>
                                <option value="2">Химчистка салона - 2500 ₽</option>
                                <option value="3">Полировка кузова - 4000 ₽</option>
                            </select>
                        </div>

                        <!-- Дата и время (в одной строке) -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">Дата</label>
                                <input type="date" class="form-control" id="date" name="date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="time" class="form-label">Время</label>
                                <input type="time" class="form-control" id="time" name="time" required>
                            </div>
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