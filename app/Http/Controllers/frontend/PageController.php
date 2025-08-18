<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Mail\ContactMail;
use App\Models\AboutPage;
use App\Models\Admin;
use App\Models\CarBooking;
use App\Models\Contact;
use App\Models\Driver;
use App\Models\DriverBooking;
use App\Models\Faq;
use App\Models\Feedback;
use App\Models\HomePage;
use App\Models\Passenger;
use App\Models\TermPolicy;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {

        $featured_rides = Vehicle::orderBy('created_at', 'desc')->with(['car_bookings' => function ($query) {
            $query->where('status', 'completed');
        }])->limit(6)->get();
        $featured_drivers = Driver::orderBy('created_at', 'desc')->where('status', '!=', 'inactive')->with(['driver_bookings' => function ($query) {
            $query->where('status', 'completed');
        }])->limit(6)->get();
        $home_page = HomePage::with('whyUs')->first();
        $faqs = Faq::where('is_active', 1)->get();
        $testimonials = Testimonial::all();
        return view('welcome', compact('featured_rides', 'featured_drivers', 'faqs', 'home_page', 'testimonials'));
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
        session()->flash('success', 'Privacy policy found');
        return view('frontend.privacy-policies', compact('term_policy'));
    }
    public function about_us()
    {
        $about = AboutPage::with('services', 'teamMembers')->first();
        return view('frontend.about-us', compact('about'));
    }
    public function vehicle_details(Vehicle $vehicle)
    {
        if (!$vehicle) {
            return redirect()->route('home')->with('error', 'Vehicle not found!');
        }
       $meta_keywords = implode(', ', $vehicle->meta_keywords ?? []);

        $meta_description = $vehicle->meta_description;

        // Fetch all dates for this vehicle that are already booked
        $bookedDates = CarBooking::where('vehicle_id', $vehicle->id)
            ->where('status', 'booked')
            ->pluck('date')
            ->map(function ($date) {
                return $date->format('Y-m-d');
            })
            ->all();

        $passenger = Auth::check() ? Passenger::where('user_id', Auth::user()->id)->first() : null;
        $vehicle_reviews = VehicleReview::where('vehicle_id', $vehicle->id)->where('status', 1)->get();

        $admin=Admin::first();

        return view('frontend.vehicle-details', [
            'vehicle' => $vehicle,
            'bookedDates' => $bookedDates,
            'meta_keywords' => $meta_keywords,
            'meta_description' => $meta_description,
            'passenger' => $passenger,
            'vehicle_reviews' => $vehicle_reviews,
            'admin'=>$admin
        ]);
    }
    public function driver_details(Driver $driver)
    {

        if (!$driver) {
            return redirect()->route('home')->with('error', 'Driver not found!');
        }
        $passenger = Auth::check() ? Passenger::where('user_id', Auth::user()->id)->first() : null;

        // Fetch all dates for this driver that are already booked
        $bookedDates = DriverBooking::where('driver_id', $driver->id)
            ->where('status', 'booked')
            ->pluck('date')
            ->map(function ($date) {
                return $date->format('Y-m-d');
            })
            ->all();

        $meta_keywords = implode(', ', json_decode($driver->meta_keywords) ?? []);
        $meta_description = $driver->meta_description;
        $user = User::where('id', $driver->user_id)->first();
        $driver_feedbacks = Feedback::where('driver_or_car_owner_id', $user->id)->where('status', 1)->get();
        return view('frontend.driver-details', [
            'driver' => $driver,
            'bookedDates' => $bookedDates,
            'meta_keywords' => $meta_keywords,
            'meta_description' => $meta_description,
            'passenger' => $passenger,
            'driver_feedbacks' => $driver_feedbacks
        ]);
    }
    public function contact_us(ContactRequest $request)
    {
        $validated = $request->validated();
        $contact = new Contact();
        $contact->first_name = $validated['first_name'];
        $contact->last_name = $validated['last_name'];
        $contact->email = $validated['email'];
        $contact->message = $validated['message'];
        $contact->save();
        $mailData = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ];
        foreach (Admin::all() as $admin) {
            Mail::to($admin->email)->send(new ContactMail($mailData));
        }
       
        return redirect()->route('home')->with('success', 'Your message has been sent successfully!');
        
    }
}
