<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'client_name', 'client_phone', 'client_email',
        'booking_date', 'booking_time', 'comment', 'status_id',
        'total_price', 'total_duration',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'total_duration' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsToMany(Service::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}