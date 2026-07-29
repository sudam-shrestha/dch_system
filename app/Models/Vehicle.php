<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;

class Vehicle extends Model
{
    //
     protected $casts = [
    'pictures' => 'array',
    'location_range'=>'array',
    'tags' => 'array',
    'meta_keywords' => 'array',
    ];
            // protected $fillable = [
            //     'car_owner_id',
            //     'vehicle_type_id',
            //     'name',
            //     'short_description',
            //     'description',
            //     'seat',
            //     'transmission',
            //     'pictures',
            //     'location_range',
            //     'meta_keywords'
            // ];
            protected $guarded = [];

            public function carOwner()
            {
                return $this->belongsTo(CarOwner::class);
            }
            public function vehicleType()
            {
                return $this->belongsTo(VehicleType::class);
            }
            public function car_bookings()
            {
                return $this->hasMany(CarBooking::class);
            }
             public function likedByPassengers(): BelongsToMany
    {
        return $this->belongsToMany(Passenger::class, 'passenger_vehicle_like');
    }

    /**
     * Check if the vehicle is liked by the current authenticated user (who is a passenger).
     */
    public function isLikedByCurrentUser(): bool
    {
        $user = Auth::user();


        // If no user is logged in, or the user is not a passenger, they can't have liked it.
        if (!$user || !$user->passenger) {
            return false;
        }

        // Eager load the relationship if it's not already loaded for efficiency.
        // This prevents N+1 query issues in a loop.
        if (!$this->relationLoaded('likedByPassengers')) {
            $this->load('likedByPassengers');
        }

        // Check if the collection of passengers who liked this vehicle contains the current user's passenger ID.
        return $this->likedByPassengers->contains('id', $user->passenger->id);
    }
}
