<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleType extends Model
{
    //
    protected $fillable = [
        'name',
    ];
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
    public function car_bookings(): HasMany
    {
        return $this->hasMany(CarBooking::class);
    }
}
