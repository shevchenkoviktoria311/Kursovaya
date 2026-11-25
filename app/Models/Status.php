<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = ['name', 'color'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
