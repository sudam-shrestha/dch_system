<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyUsService extends Model
{
    //
    public function home(){
        return $this->belongsTo(HomePage::class);
    }
}
