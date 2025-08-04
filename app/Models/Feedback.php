<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    //
    protected $table = 'feedbacks';

    public function user()
    {
        return $this->belongsTo(User::class,'driver_or_car_owner_id','id');
    }
    public function actualUser(){
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }
}
