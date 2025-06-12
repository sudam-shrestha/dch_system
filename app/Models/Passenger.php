<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Passenger extends Model
{
     public function car_bookings(): BelongsTo
    {
        return $this->belongsTo(CarBooking::class);
    }
}
