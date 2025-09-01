<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverAvailability extends Model
{
    //
    protected $fillable=[
        'driver_id',
        'remarks',
        'availability'
    ];
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
