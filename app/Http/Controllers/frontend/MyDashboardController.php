<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\CarBooking;
use App\Models\DriverBooking;
use App\Models\Passenger;
use App\Models\Vehicle;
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
    // Your existing dashboard function remains the same.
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
        ->paginate($perPage, ['*'], 'carPage'); 

    $driverBookings = $passenger->driver_bookings()
        ->with('driver')
        ->latest()
        ->paginate($perPage, ['*'], 'driverPage'); 

    $likedVehicles = $passenger->likedVehicles()
        ->latest()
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

/**
 * Handle AJAX search requests for the dashboard tabs.
 */
public function search(Request $request)
{
    if (!$request->ajax()) {
        abort(404);
    }

    $perPage = 6;
    $user = Auth::user();
    $passenger = Passenger::where('user_id', $user->id)->first();
    
    if (!$passenger) {
        return response()->json(['error' => 'Passenger not found.'], 404);
    }
    
    $queryInput = $request->input('query', '');
    $type = $request->input('type');

    // Prepare keywords for searching
    $keywords = array_unique(preg_split('/\s+/', strtolower($queryInput), -1, PREG_SPLIT_NO_EMPTY));
    
    switch ($type) {
        case 'vehicle_bookings':
            // This case is working correctly, keeping it as is.
            $queryBuilder = $passenger->car_bookings()->with(['vehicle', 'vehicle.vehicleType']);
            if (!empty($keywords)) {
                $queryBuilder->where(function ($q) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        $q->orWhere('from', 'LIKE', "%{$keyword}%")
                          ->orWhere('to', 'LIKE', "%{$keyword}%")
                          ->orWhereHas('vehicle', fn($vq) => $vq->where('name', 'LIKE', "%{$keyword}%"));
                    }
                });
            }
            $carBookings = $queryBuilder->latest()->paginate($perPage, ['*'], 'carPage');
            return view('frontend.dashboard.partials.vehicle_bookings_list', compact('carBookings'))->render();

        case 'driver_bookings':
            // This case is working correctly, keeping it as is.
            $queryBuilder = $passenger->driver_bookings()->with('driver');
            if (!empty($keywords)) {
                $queryBuilder->where(function ($q) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        $q->orWhere('from', 'LIKE', "%{$keyword}%")
                          ->orWhere('to', 'LIKE', "%{$keyword}%")
                          ->orWhereHas('driver', fn($dq) => $dq->where('name', 'LIKE', "%{$keyword}%"));
                    }
                });
            }
            $driverBookings = $queryBuilder->latest()->paginate($perPage, ['*'], 'driverPage');
            return view('frontend.dashboard.partials.driver_bookings_list', compact('driverBookings'))->render();

        case 'liked_vehicles':
            // CORRECTED AND IMPROVED LOGIC FOR LIKED VEHICLES
            $queryBuilder = $passenger->likedVehicles();

            if (!empty($keywords)) {
                $relevanceClauses = [];
                $bindings = [];
                
                foreach ($keywords as $keyword) {
                    // We build CASE statements for a more reliable score
                    $relevanceClauses[] = "(CASE WHEN LOWER(name) LIKE ? THEN 3 ELSE 0 END)";
                    $relevanceClauses[] = "(CASE WHEN LOWER(location_range) LIKE ? THEN 2 ELSE 0 END)";
                    $relevanceClauses[] = "(CASE WHEN LOWER(transmission) LIKE ? THEN 1 ELSE 0 END)";
                    
                    // Add bindings for each CASE statement
                    $bindings = array_merge($bindings, ["%{$keyword}%", "%{$keyword}%", "%{$keyword}%"]);
                }
                
                $relevanceSql = implode(' + ', $relevanceClauses);

                $queryBuilder
                    // THE FIX: Select the table's columns explicitly to avoid conflicts
                    ->select('vehicles.*') 
                    ->selectRaw("({$relevanceSql}) as relevance", $bindings)
                    ->where(function ($q) use ($keywords) {
                        foreach ($keywords as $keyword) {
                            $q->orWhere('name', 'LIKE', "%{$keyword}%")
                              ->orWhere('transmission', 'LIKE', "%{$keyword}%")
                              ->orWhere('seat', 'LIKE', "%{$keyword}%")
                              ->orWhere('location_range', 'LIKE', "%{$keyword}%");
                        }
                    })
                    ->orderBy('relevance', 'desc');
            }
            
            $likedVehicles = $queryBuilder->latest()->paginate($perPage, ['*'], 'likedPage');
            return view('frontend.dashboard.partials.liked_vehicles_list', compact('likedVehicles'))->render();

        case 'liked_drivers':
            // CORRECTED AND IMPROVED LOGIC FOR LIKED DRIVERS
            $queryBuilder = $passenger->likedDrivers();

            if (!empty($keywords)) {
                $relevanceClauses = [];
                $bindings = [];
                
                foreach ($keywords as $keyword) {
                    $relevanceClauses[] = "(CASE WHEN LOWER(name) LIKE ? THEN 3 ELSE 0 END)";
                    $relevanceClauses[] = "(CASE WHEN LOWER(address) LIKE ? THEN 2 ELSE 0 END)";
                    $bindings = array_merge($bindings, ["%{$keyword}%", "%{$keyword}%"]);
                }

                $relevanceSql = implode(' + ', $relevanceClauses);
                
                $queryBuilder
                    // THE FIX: Select the table's columns explicitly
                    ->select('drivers.*') 
                    ->selectRaw("({$relevanceSql}) as relevance", $bindings)
                    ->where(function ($q) use ($keywords) {
                        foreach ($keywords as $keyword) {
                            $q->orWhere('name', 'LIKE', "%{$keyword}%")
                              ->orWhere('address', 'LIKE', "%{$keyword}%");
                        }
                    })
                    ->orderBy('relevance', 'desc');
            }
            
            $likedDrivers = $queryBuilder->latest()->paginate($perPage, ['*'], 'likedDriverPage');
            return view('frontend.dashboard.partials.liked_drivers_list', compact('likedDrivers'))->render();
    }
    
    return response()->json(['error' => 'Invalid type.'], 400);
}

   

// ... your other methods ...

public function cancelCarBooking(Request $request, CarBooking $booking) // Add Request
{
    // Authorization: You should add a policy or gate here for security
    // For example: Gate::authorize('cancel', $booking);

    if (in_array($booking->status, ['pending', 'rejected', 'booked'])) {
        $booking->delete();
        
        // THE AJAX CHANGE: Check if the request is AJAX
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Vehicle booking has been deleted.'
            ]);
        }
        
        return redirect()->route('my-dashboard.main')->with('success', 'Vehicle booking has been deleted.');
    }

    // Handle error case for AJAX
    if ($request->ajax()) {
        return response()->json([
            'status' => 'error',
            'message' => 'This booking cannot be deleted.'
        ], 422); // 422 Unprocessable Entity is a good status code here
    }

    return redirect()->route('my-dashboard.main')->with('error', 'This booking cannot be deleted.');
}

public function cancelDriverBooking(Request $request, DriverBooking $booking) // Add Request
{
    // Authorization check
    
    if (in_array($booking->status, ['pending', 'booked', 'rejected'])) {
        $booking->delete();

        // THE AJAX CHANGE: Check if the request is AJAX
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Driver booking has been deleted.'
            ]);
        }

        return redirect()->route('my-dashboard.main')->with('success', 'Driver booking has been deleted.');
    }

    // Handle error case for AJAX
    if ($request->ajax()) {
        return response()->json([
            'status' => 'error',
            'message' => 'This booking cannot be deleted.'
        ], 422);
    }

    return redirect()->route('my-dashboard.main')->with('error', 'This booking cannot be deleted.');
}

}