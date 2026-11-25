<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Status;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Главная страница админки (дашборд)
    public function index()
    {
        $totalBookings = Booking::count();
        $newBookings = Booking::whereHas('status', function($q) {
            $q->where('name', 'Новая');
        })->count();
        
        return view('admin.dashboard', compact('totalBookings', 'newBookings'));
    }

    // Список всех заявок с фильтрацией
    public function bookings(Request $request)
    {
        // ВАЖНО: используем with(['services', ...]) так как теперь услуг несколько
        $query = Booking::with(['services', 'status', 'user'])->latest();

        // Фильтр по статусу
        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        // Поиск по имени или телефону
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                  ->orWhere('client_phone', 'like', "%{$search}%");
            });
        }

        $bookings = $query->paginate(10);
        $statuses = Status::all();

        return view('admin.bookings', compact('bookings', 'statuses'));
    }

    // Изменение статуса заявки
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);

        $booking->update(['status_id' => $request->status_id]);

        return back()->with('success', 'Статус заявки обновлен!');
    }
}