@extends('layout/layout')

@section('content')
<div class="container py-5">
    <h1>Панель администратора</h1>
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5>Всего заявок</h5>
                    <h2 class="display-4">{{ $totalBookings }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card bg-warning text-dark shadow">
                <div class="card-body">
                    <h5>Новых заявок</h5>
                    <h2 class="display-4">{{ $newBookings }}</h2>
                </div>
            </div>
        </div>
    </div>
    <a href="{{ route('admin.bookings') }}" class="btn btn-dark btn-lg mt-3">Перейти к заявкам</a>
</div>
@endsection