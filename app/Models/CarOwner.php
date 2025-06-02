<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
