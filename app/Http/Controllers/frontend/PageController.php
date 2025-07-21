<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Faq;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(){
        $featured_rides = Vehicle::orderBy('created_at', 'desc')->with('car_bookings')->limit(6)->get();
        $featured_drivers = Driver::orderBy('created_at', 'desc')->with('driver_bookings')->limit(6)->get();
        $faqs = Faq::where('is_active',1)->get();
        return view('welcome',compact('featured_rides','featured_drivers','faqs'));
    }

    
}
