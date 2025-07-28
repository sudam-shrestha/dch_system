<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarBooking extends Model
{
       protected $casts = [
        'date' => 'date', 
    ];
    public function passenger(): BelongsTo
    {   
        return $this->belongsTo(Passenger::class);
    }
    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function car_owner(): BelongsTo
    {   
        return $this->belongsTo(CarOwner::class, 'car_owner_id');
    }
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
    public function vehicle_type(): BelongsTo
    {   
        return $this->belongsTo(VehicleType::class);
    }
    public function vehicle(): BelongsTo
    {   
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
    public function getDepartureTimeAttribute($value)
    {
       
        return Carbon::parse($value)->format('h:i A'); // e.g., "12:00 PM" or "03:30 PM"
    }
}
