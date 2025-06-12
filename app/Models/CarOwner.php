<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarOwner extends Model
{
    //
 
    protected $fillable=[
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'status',
        'amount'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

     public function car_bookings(): HasMany
    {
        return $this->hasMany(CarBooking::class);
    }
}
