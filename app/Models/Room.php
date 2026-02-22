<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['room_no', 'room_type', 'price', 'capacity', 'status'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}