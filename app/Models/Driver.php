<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    //
   
    protected $fillable=[
    'user_id',
       'name',
       'email',
       'phone',
       'address',
       'driving_licence',
       'profile_picture',
       'experience',
       'age',
       'status',
       'due'
    ];
}
