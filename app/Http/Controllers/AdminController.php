<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;      // ← ЭТОЙ СТРОКИ НЕ ХВАТАЕТ
use App\Models\Status;
use App\Models\User;
use App\Models\Review;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Главная страница админки
    public function index()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'new_bookings' => Booking::where('status_id', Status::where('name', 'Новая')->value('id'))->count(),
            'completed_bookings' => Booking::where('status_id', Status::where('name', 'Выполнена')->value('id'))->count(),
            'total_services' => Service::count(),
        ];
    
        return view('admin.dashboard', compact('stats'));
    }

    // Список всех заявок с фильтрацией
    public function bookings(Request $request)
    {
        // ВАЖНО: используем with(['services', ...]) так как теперь услуг несколько
        $query = Booking::with(['service', 'status', 'user'])->latest();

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

    public function reviews()
{
    $reviews = Review::with(['user', 'service'])
        ->latest()
        ->paginate(15);

    return view('admin.reviews', compact('reviews'));
}

public function approveReview(Review $review)
{
    $review->update(['is_approved' => true]);
    return back()->with('success', 'Отзыв одобрен');
}

public function deleteReview(Review $review)
{
    $review->delete();
    return back()->with('success', 'Отзыв удалён');
}

    // Список услуг
public function services()
{
    $services = Service::with('category')->latest()->paginate(15);
    $categories = Category::all();
    return view('admin.services', compact('services', 'categories'));
}

// Форма добавления
public function createService()
{
    $categories = Category::all();
    return view('admin.service-form', compact('categories'));
}

// Сохранение новой услуги
public function storeService(Request $request)
{
    $validate = $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'duration' => 'required|integer|min:5|max:480',
        'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        'is_active' => 'boolean',
    ]);

    $data = $validate;
    $data['is_active'] = $request->has('is_active');

    // Загрузка изображения
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('services', 'public');
    }

    Service::create($data);

    return redirect()->route('admin.services')->with('success', 'Услуга добавлена');
}

// Форма редактирования
public function editService(Service $service)
{
    $categories = Category::all();
    return view('admin.service-form', compact('service', 'categories'));
}

// Обновление услуги
public function updateService(Request $request, Service $service)
{
    $validate = $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'duration' => 'required|integer|min:5|max:480',
        'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        'is_active' => 'boolean',
    ]);

    $data = $validate;
    $data['is_active'] = $request->has('is_active');

    if ($request->hasFile('image')) {
        // Удаляем старое изображение, если оно было
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $data['image'] = $request->file('image')->store('services', 'public');
    }

    $service->update($data);

    return redirect()->route('admin.services')->with('success', 'Услуга обновлена');
}

// Удаление услуги
public function deleteService(Service $service)
{
    if ($service->image) {
        Storage::disk('public')->delete($service->image);
    }
    $service->delete();
    return back()->with('success', 'Услуга удалена');
}
}