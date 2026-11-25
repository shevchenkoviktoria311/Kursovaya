<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Status;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Показ формы заявки
    public function create()
    {
        $services = Service::where('is_active', true)->get();
        return view('booking', compact('services'));
    }

    // Обработка отправки формы (гость или клиент)
    public function store(Request $request)
    {
        $validate = $request->validate([
            'client_name' => 'required|string|max:100',
            'client_phone' => 'required|string|max:20',
            'client_email' => 'nullable|email',
            'services' => 'required|array', // Теперь это массив
            'services.*' => 'exists:services,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'comment' => 'nullable|string|max:500',
        ]);
        
        $newStatus = Status::where('name', 'Новая')->first();
        $statusId = $newStatus ? $newStatus->id : 1;
        
        // Создаем заявку (без service_id, так как услуг теперь много)
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'client_name' => $validate['client_name'],
            'client_phone' => $validate['client_phone'],
            'client_email' => $validate['client_email'] ?? null,
            'booking_date' => $validate['booking_date'],
            'booking_time' => $validate['booking_time'],
            'comment' => $validate['comment'] ?? null,
            'status_id' => $statusId,
        ]);
        
        // Привязываем выбранные услуги к заявке
        $booking->services()->attach($validate['services']);
        
        return back()->with('success', 'Заявка успешно создана!');
    }

    // Список заявок в админке
    public function index(Request $request)
    {
        $query = Booking::with(['service', 'status', 'user']);

        // Фильтр по статусу
        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        // Поиск по имени или телефону
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%$search%")
                  ->orWhere('client_phone', 'like', "%$search%");
            });
        }

        $bookings = $query->latest()->paginate(15);
        $statuses = Status::all();

        return view('admin.bookings', compact('bookings', 'statuses'));
    }

    // Изменение статуса заявки
    public function updateStatus(Request $request, Booking $booking)
    {
        $validate = $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);

        $booking->update(['status_id' => $validate['status_id']]);

        return back()->with('success', 'Статус обновлён');
    }

    // Удаление заявки
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Заявка удалена');
    }
}