<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleReview extends Model
{
    //
    protected $guarded = [];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }
}
