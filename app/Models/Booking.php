<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'client_name', 'client_phone', 'client_email',
        'service_id', 'booking_date', 'booking_time', 'comment', 'status_id',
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