<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarBooking extends Model
{
       protected $casts = [
        'date' => 'date', // Or 'datetime' if it includes time
    ];
    public function passenger(): BelongsTo
    {   
        return $this->belongsTo(Passenger::class);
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
}
