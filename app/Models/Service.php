<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'description',
        'price',
        'duration',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Связь с категорией (одна услуга — одна категория)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Связь с заявками (много-много через booking_service)
    public function bookings()
    {
        return $this->belongsToMany(Booking::class);
    }
}