<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Status;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $services = Service::where('is_active', true)->get();
        $selectedServiceId = $request->query('service_id');
        return view('booking', compact('services', 'selectedServiceId'));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'client_name' => 'required|string|max:100',
            'client_phone' => 'required|string|max:20',
            'client_email' => 'nullable|email',
            'service_id' => 'required|array|min:1',
            'service_id.*' => 'exists:services,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'comment' => 'nullable|string|max:500',
        ]);

        $newStatus = Status::where('name', 'Новая')->first();

        // Считаем итоговую стоимость и время
        $selectedServices = Service::whereIn('id', $validate['service_id'])->get();
        $totalPrice = $selectedServices->sum('price');
        $totalDuration = $selectedServices->sum('duration');

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'client_name' => $validate['client_name'],
            'client_phone' => $validate['client_phone'],
            'client_email' => $validate['client_email'] ?? null,
            'booking_date' => $validate['booking_date'],
            'booking_time' => $validate['booking_time'],
            'comment' => $validate['comment'] ?? null,
            'status_id' => $newStatus->id,
            'total_price' => $totalPrice,
            'total_duration' => $totalDuration,
        ]);

        $booking->service()->attach($validate['service_id']);

        return back()->with('success', 'Заявка отправлена. Мы свяжемся с вами для подтверждения.');
    }

    public function index(Request $request)
    {
        $query = Booking::with(['service', 'status', 'user']);

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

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

    public function updateStatus(Request $request, Booking $booking)
    {
        $validate = $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);

        $booking->update(['status_id' => $validate['status_id']]);

        return back()->with('success', 'Статус обновлён');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Заявка удалена');
    }
}