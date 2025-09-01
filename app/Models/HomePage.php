<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePage extends Model
{
    //
    protected $casts = [
        'hero_images' => 'array',
        'why_us_images' => 'array',
       

    ];
    public function whyUs(){
        return $this->hasMany(WhyUsService::class);
    }
}
