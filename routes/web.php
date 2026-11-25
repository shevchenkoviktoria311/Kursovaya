<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;

// Главная и статические страницы
Route::get('/', function () { return view('home'); })->name('home');
Route::get('/services', function () { return view('services'); })->name('services');
Route::get('/promotions', function () { return view('promotions'); })->name('promotions');
Route::get('/contacts', function () { return view('contacts'); })->name('contacts');
Route::get('/about', function () { return view('about'); })->name('about');

// Авторизация
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Заявки (Booking)
// Маршрут для показа формы (GET) - использует метод create контроллера
Route::get('/booking', [BookingController::class, 'create'])->name('booking');
// Маршрут для сохранения (POST) - использует метод store контроллера
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Личный кабинет (Профиль)
Route::get('/profile', function () {
    // Получаем заявки текущего авторизованного пользователя вместе с услугой и статусом
    $bookings = auth()->user()->bookings()->with(['service', 'status'])->latest()->get();
    return view('profile', compact('bookings'));
})->middleware('auth')->name('profile');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::patch('/bookings/{booking}/status', [AdminController::class, 'updateStatus'])->name('bookings.status');
});