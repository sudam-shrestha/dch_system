<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    //
     protected $casts = [
    'pictures' => 'array',
    'location_range'=>'array',
    'tags' => 'array',
    'meta_keywords' => 'array',
    ];
            protected $fillable = [
                'car_owner_id',
                'vehicle_type_id',
                'name',
                'short_description',
                'description',
                'seat',
                'transmission',
                'pictures',
                'location_range',
                'meta_keywords'
            ];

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
}
