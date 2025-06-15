<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverBooking extends Model
{
    //
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }
    
}
