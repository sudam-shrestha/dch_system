<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Passenger extends Model
{
     public function car_bookings(): HasMany
    {
        return $this->hasMany(CarBooking::class);
    }
    public function driver_bookings(): HasMany
    {
        return $this->hasMany(DriverBooking::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function likedVehicles(): BelongsToMany
    {
        return $this->belongsToMany(Vehicle::class, 'passenger_vehicle_like');
    }
 
    public function likedDrivers(): BelongsToMany
    {
        return $this->belongsToMany(Driver::class, 'passenger_driver_like');
    }

}
