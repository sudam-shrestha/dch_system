<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarFeedback extends Model
{
    //
    protected $tables= 'car_feedbacks';

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
