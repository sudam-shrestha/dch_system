<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;
    protected $casts = [
    'language' => 'array',
    'driving_licences' => 'array',
];


   
    protected $fillable=[
    'user_id',
       'name',
       'email',
       'phone',
       'address',
       'driving_licences',
       'profile_picture',
       'experience',
       'age',
       'status',
       'due',
       'language'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function driver_availabilities()
    {
        return $this->hasMany(DriverAvailability::class);
    }
    public function car_bookings()
    {
        return $this->hasMany(CarBooking::class);
    }
    public function driver_bookings()
    {
        return $this->hasMany(DriverBooking::class);
    }
}
