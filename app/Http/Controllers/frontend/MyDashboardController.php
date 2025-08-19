<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\CarBooking;
use App\Models\DriverBooking;
use App\Models\Passenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MyDashboardController extends Controller
{
    /**
     * Display the user's dashboard with their bookings.
     */
     public function dashboard()
    {
        $perPage = 6;
        $user = Auth::user();
        if (!$user) {
            return view('auth.login')->with('error', 'Please login first');
        }
        if ($user->role == 'driver' || $user->role == 'car_owner') {
            return redirect()->back()->with('warning', 'You are not allowed to view this dashboard.');
        }

        $passenger = Passenger::where('user_id', $user->id)->first();

        if (!$passenger) {
            return redirect()->route('home')->with('error', 'Sorry You cannot view your dashboard because you are not a passenger.');
        }

        $carBookings = $passenger->car_bookings()
            ->with(['vehicle', 'vehicle.vehicleType'])
            ->latest()
            // Use a different page name for this paginator
            ->paginate($perPage, ['*'], 'carPage'); 

        $driverBookings = $passenger->driver_bookings()
            ->with('driver')
            ->latest()
            // Use a different page name for this paginator
            ->paginate($perPage, ['*'], 'driverPage'); 

        // ADDED: Fetch liked vehicles
        $likedVehicles = $passenger->likedVehicles()
            ->latest()
             // Use a different page name for this paginator
            ->paginate($perPage, ['*'], 'likedPage');

        $likedDrivers = $passenger->likedDrivers()
        ->latest()
        ->paginate($perPage, ['*'], 'likedDriverPage');

        return view('frontend.dashboard.index', [
            'carBookings' => $carBookings,
            'driverBookings' => $driverBookings,
            'likedVehicles' => $likedVehicles, 
            'likedDrivers' => $likedDrivers
        ]);
    }
     public function cancelCarBooking(CarBooking $booking)
    {
        // Authorization: Ensure the user owns this booking
     

        // Logic: Only allow cancellation for pending or confirmed bookings
        if (in_array($booking->status, ['pending','rejected','booked'])) {
            $booking->delete();
           
            return redirect()->route('my-dashboard.main')->with('success', 'Vehicle booking has deleted.');
        }

        return redirect()->route('my-dashboard.main')->with('error', 'This booking cannot be cancelled.');
    }

    /**
     * Cancel a specific driver booking for the authenticated user.
     */
    public function cancelDriverBooking(DriverBooking $booking)
    {
        // Authorization: Ensure the user owns this booking
      

        // Logic: Only allow cancellation for pending or confirmed bookings
        if (in_array($booking->status, ['pending','booked','rejected'])) {
            $booking->delete();
            return redirect()->route('my-dashboard.main')->with('success', 'Driver booking has been deleted');
        }


        return redirect()->route('my-dashboard.main')->with('error', 'This booking cannot be deleted.');
    }
}