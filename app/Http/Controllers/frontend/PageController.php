<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\CarBooking;
use App\Models\Driver;
use App\Models\Faq;
use App\Models\TermPolicy;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featured_rides = Vehicle::orderBy('created_at', 'desc')->with('car_bookings')->limit(6)->get();
        $featured_drivers = Driver::orderBy('created_at', 'desc')->where('status', '!=', 'inactive')->with('driver_bookings')->limit(6)->get();
        $faqs = Faq::where('is_active', 1)->get();
        return view('welcome', compact('featured_rides', 'featured_drivers', 'faqs'));
    }
    public function terms_conditions()
    {
        $term_policy = TermPolicy::first();
        if (!$term_policy) {
            return redirect()->route('home')->with('error', 'Terms and conditions not found!');
        }
        return view('frontend.terms-conditions', compact('term_policy'));
    }
    public function privacy_policy()
    {
        $term_policy = TermPolicy::first();
        if (!$term_policy) {
            return redirect()->route('home')->with('error', 'Privacy policy not found!');
        }
        return view('frontend.privacy-policies', compact('term_policy'));
    }
    public function about_us()
    {
        return view('frontend.about-us');
    }
    public function vehicle_details(Vehicle $vehicle)
    {
        if(!$vehicle){
            return redirect()->route('home')->with('error', 'Vehicle not found!');
        }
        $meta_keywords = implode(', ', json_decode($vehicle->meta_keywords) ?? []);
        $meta_description = $vehicle->meta_description;

        // Fetch all dates for this vehicle that are already booked
        $bookedDates = CarBooking::where('vehicle_id', $vehicle->id)
            ->where('status', 'booked')
            ->pluck('date')
            ->map(function ($date) {
                return $date->format('Y-m-d');
            })
            ->all();


        return view('frontend.vehicle-details', [
            'vehicle' => $vehicle,
            'bookedDates' => $bookedDates,
            'meta_keywords' => $meta_keywords,
            'meta_description' => $meta_description
        ]);
    }

     public function notFound()
    {
        // Return the 404 error view and set the correct HTTP status code.
        return view('frontend.errors.404');
    }

}
