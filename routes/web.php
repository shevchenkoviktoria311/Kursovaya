<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;

// ==================== ПУБЛИЧНЫЕ МАРШРУТЫ ====================

Route::get('/', function () { return view('home'); })->name('home');

Route::get('/services', function () {
    $categories = \App\Models\Category::with(['services' => function ($q) {
        $q->where('is_active', true)->orderBy('price');
    }])->orderBy('name')->get();
    return view('services', compact('categories'));
})->name('services');

Route::get('/promotions', function () { return view('promotions'); })->name('promotions');
Route::get('/contacts', function () { return view('contacts'); })->name('contacts');
Route::get('/about', function () { return view('about'); })->name('about');


// ==================== АВТОРИЗАЦИЯ ====================

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==================== ЗАЯВКИ ====================

Route::get('/booking', [BookingController::class, 'create'])->name('booking');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');


// ==================== ПРОФИЛЬ КЛИЕНТА ====================

Route::get('/profile', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    $bookings = auth()->user()->bookings()->with(['service', 'status'])->latest()->get();
    return view('profile', compact('bookings'));
})->middleware('auth')->name('profile');

Route::post('/profile/avatar', [AuthController::class, 'updateAvatar'])->middleware('auth')->name('profile.avatar');
Route::delete('/profile/avatar', [AuthController::class, 'deleteAvatar'])->middleware('auth')->name('profile.avatar.delete');

// НОВЫЙ МАРШРУТ — создание отзыва
Route::post('/reviews', [AuthController::class, 'storeReview'])->middleware('auth')->name('reviews.store');


// ==================== АДМИН-ПАНЕЛЬ ====================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::patch('/bookings/{booking}/status', [AdminController::class, 'updateStatus'])->name('bookings.status');

    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::get('/services/create', [AdminController::class, 'createService'])->name('services.create');
    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
    Route::get('/services/{service}/edit', [AdminController::class, 'editService'])->name('services.edit');
    Route::put('/services/{service}', [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [AdminController::class, 'deleteService'])->name('services.delete');

    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::patch('/reviews/{review}/approve', [AdminController::class, 'approveReview'])->name('reviews.approve');
    Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.delete');
});