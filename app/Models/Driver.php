<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;

class Driver extends Model
{
    use HasFactory;

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'language' => 'array',
        'driving_licence'=>'array',
        'experience' => 'integer', // Added: Cast experience to integer on the PHP side (though DB queries still need CAST for comparisons).
        'age' => 'integer', // Optional: If age is used similarly.
    ];
    
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'email',
        'phone',
        'address',
        'driving_licence',
        'profile_picture',
        'experience',
        'age',
        'rating',
        'price',
        'vehicle_type_id',
        'language',
        'status',
        'due',
    ];

    // Relationships remain the same
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }
    
    public function driver_availabilities()
    {
        return $this->hasMany(DriverAvailability::class);
    }
    
    public function driver_bookings()
    {
        return $this->hasMany(DriverBooking::class);
    }
    
    public function likedByPassengers(): BelongsToMany
    {
        return $this->belongsToMany(Passenger::class, 'passenger_driver_like');
    }

    public function isLikedByCurrentUser(): bool
    {
        $user = Auth::user();
        if (!$user || !$user->passenger) return false;
        
        if (!$this->relationLoaded('likedByPassengers')) {
            $this->load('likedByPassengers');
        }
        return $this->likedByPassengers->contains('id', $user->passenger->id);
    }
}