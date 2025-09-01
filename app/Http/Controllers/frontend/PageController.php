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
use App\Models\DriverReview;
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
        // if (!$term_policy) {
        //     return redirect()->route('home')->with('error', 'Terms and conditions not found!');
        // }
        return view('frontend.terms-conditions', compact('term_policy'));
    }
    public function privacy_policy()
    {

        $term_policy = TermPolicy::first();
        // if (!$term_policy) {
        //     return redirect()->route('home')->with('error', 'Privacy policy not found!');
        // }
       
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
        $driver_feedbacks = DriverReview::where('driver_id', $driver?->id)->where('status', 1)->get() ?? [];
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

    // If mail is not configured
    if (!config('mail.mailers')) {
        if ($request->expectsJson()) {
          return response()->json(['message' => 'Mail settings are not configured.'], 422);

        }
        return redirect()->route('home')->with('notice', 'Mail settings are not configured.');
    }

    // Save contact
    $contact = new Contact($validated);
    $contact->save();

    // Send mails
    $mailData = $validated;
    foreach (Admin::all() as $admin) {
        Mail::to($admin->email)->send(new ContactMail($mailData));
    }

    // Success response
    if ($request->expectsJson()) {
        return response()->json(['message' => 'Your message has been sent successfully!']);
    }

    return redirect()->route('home')->with('success', 'Your message has been sent successfully!');
}

}
