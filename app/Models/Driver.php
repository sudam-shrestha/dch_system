<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;

class Driver extends Model
{
    use HasFactory;
    protected $casts = [
    'language' => 'array',
    'driving_licence' => 'array',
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
      public function likedByPassengers(): BelongsToMany
    {
        return $this->belongsToMany(Passenger::class, 'passenger_driver_like');
    }

    /**
     * Check if the driver is liked by the current authenticated user (who is a passenger).
     */
    public function isLikedByCurrentUser(): bool
    {
        $user = Auth::user();

        if (!$user || !$user->passenger) {
            return false;
        }
        
        if (!$this->relationLoaded('likedByPassengers')) {
            $this->load('likedByPassengers');
        }

        return $this->likedByPassengers->contains('id', $user->passenger->id);
    }
}
