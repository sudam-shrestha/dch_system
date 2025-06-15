<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    //
       
    protected $fillable=[
        'name',
        'email',
        'phone',
        'tel',
        'pan',
        'logo',
        'facebook', 
        'instagram',
        'youtube',
        'twitter',
        'playstore',
        'appstore',
    ];
    
}
