<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Status;
use App\Models\Review;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username|alpha_num',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validate['name'],
            'username' => $validate['username'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
            'role' => 'client',
        ]);

        Auth::login($user);

        return redirect()->route('profile')->with('success', 'Регистрация прошла успешно');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validate = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $user = User::where('username', $validate['username'])->first();

        if ($user && Auth::attempt(['username' => $validate['username'], 'password' => $validate['password']])) {
            $request->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('profile')->with('success', 'Добро пожаловать!');
        }

        return back()->with('error', 'Неверный логин или пароль');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,webp|max:2048',
        ]);

        if ($request->user()->avatar) {
            Storage::disk('public')->delete($request->user()->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $request->user()->update(['avatar' => $path]);

        return back()->with('success', 'Аватар обновлён');
    }

    public function deleteAvatar(Request $request)
    {
        if ($request->user()->avatar) {
            Storage::disk('public')->delete($request->user()->avatar);
            $request->user()->update(['avatar' => null]);
        }

        return back()->with('success', 'Аватар удалён');
    }

    // ===== НОВЫЙ МЕТОД: Сохранение отзыва =====
    public function storeReview(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:500',
        ]);

        $booking = Booking::with(['service', 'status'])->findOrFail($request->booking_id);

        // Проверяем, что заявка принадлежит текущему пользователю
        if ($booking->user_id !== auth()->id()) {
            return back()->with('error', 'Вы не можете оставить отзыв на чужую заявку');
        }

        // Проверяем, что заявка выполнена
        if ($booking->status->name !== 'Выполнена') {
            return back()->with('error', 'Отзыв можно оставить только на выполненную заявку');
        }

        // Проверяем, что отзыв ещё не оставлен
        $exists = Review::where('user_id', auth()->id())
            ->where('booking_id', $booking->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Вы уже оставили отзыв на эту заявку');
        }

        // Берём первую услугу из заявки
        $serviceId = $booking->service->first()?->id;

        Review::create([
            'user_id' => auth()->id(),
            'service_id' => $serviceId,
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'text' => $request->text,
            'is_approved' => false,
        ]);

        return back()->with('success', 'Отзыв отправлен на модерацию');
    }
}