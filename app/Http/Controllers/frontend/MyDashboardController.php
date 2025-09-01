<?php
namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Passenger;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class MyDashboardController extends Controller
{
    public function __construct()
    {
        $v_types = VehicleType::all();
        View::share(['v_types' => $v_types]);
    }

    public function dashboard(Request $request)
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
            return redirect()->route('home')->with('error', 'Sorry, you cannot view your dashboard because you are not a passenger.');
        }

        if ($request->ajax()) {
            return $this->handleAjaxRequest($request, $passenger);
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
    public function cancelCarBooking($id)
{
    $user = Auth::user();
    $passenger = Passenger::where('user_id', $user->id)->firstOrFail();

    $booking = $passenger->car_bookings()->findOrFail($id);
    $booking->delete();

    return response()->json(['message' => 'Vehicle booking deleted successfully.']);
}

public function cancelDriverBooking($id)
{
    $user = Auth::user();
    $passenger = Passenger::where('user_id', $user->id)->firstOrFail();

    $booking = $passenger->driver_bookings()->findOrFail($id);
    $booking->delete();

    return response()->json(['message' => 'Driver booking deleted successfully.']);
}
public function search(Request $request)
{
    $user = Auth::user();
    $passenger = Passenger::where('user_id', $user->id)->first();

    if (!$passenger) {
        return response()->json(['content' => '', 'pagination' => '']);
    }

    return $this->handleAjaxRequest($request, $passenger);
}

    protected function handleAjaxRequest(Request $request, Passenger $passenger)
    {
        $perPage = 4;
        $type = $request->input('type');
        $query = $request->input('query');

        $data = $this->buildQuery($passenger, $type, $query)->paginate($perPage, ['*'], $this->getPageName($type));

        $viewMap = [
            'vehicle_bookings' => 'frontend.dashboard.partials.vehicle_bookings_list',
            'driver_bookings' => 'frontend.dashboard.partials.driver_bookings_list',
            'liked_vehicles' => 'frontend.dashboard.partials.liked_vehicles_list',
            'liked_drivers' => 'frontend.dashboard.partials.liked_drivers_list',
        ];

        $paginationView = 'frontend.dashboard.partials.pagination';

        return response()->json([
            'content' => view($viewMap[$type], [$this->getDataKey($type) => $data])->render(),
            'pagination' => view($paginationView, ['paginator' => $data, 'type' => $type])->render(),
        ], 200, [], JSON_PRETTY_PRINT);
    }

    protected function buildQuery(Passenger $passenger, $type, $query)
    {
        switch ($type) {
            case 'vehicle_bookings':
                $q = $passenger->car_bookings()->with(['vehicle', 'vehicle.vehicleType']);
                if ($query) {
                    $q->where(function ($q) use ($query) {
                        $q->where('from', 'like', '%' . $query . '%')
                          ->orWhere('to', 'like', '%' . $query . '%')
                          ->orWhereHas('vehicle', function ($q) use ($query) {
                              $q->where('name', 'like', '%' . $query . '%');
                          });
                    });
                }
                return $q->latest();

            case 'driver_bookings':
                $q = $passenger->driver_bookings()->with('driver');
                if ($query) {
                    $q->where(function ($q) use ($query) {
                        $q->where('from', 'like', '%' . $query . '%')
                          ->orWhere('to', 'like', '%' . $query . '%')
                          ->orWhereHas('driver', function ($q) use ($query) {
                              $q->where('name', 'like', '%' . $query . '%');
                          });
                    });
                }
                return $q->latest();

            case 'liked_vehicles':
                $q = $passenger->likedVehicles();
                if ($query) {
                    $q->where('name', 'like', '%' . $query . '%')
                      ->orWhere('location', 'like', '%' . $query . '%');
                }
                return $q->latest();

            case 'liked_drivers':
                $q = $passenger->likedDrivers();
                if ($query) {
                    $q->where('name', 'like', '%' . $query . '%')
                      ->orWhere('address', 'like', '%' . $query . '%');
                }
                return $q->latest();

            default:
                abort(400, 'Invalid type');
        }
    }

    protected function getPageName($type)
    {
        $pageNames = [
            'vehicle_bookings' => 'carPage',
            'driver_bookings' => 'driverPage',
            'liked_vehicles' => 'likedPage',
            'liked_drivers' => 'likedDriverPage',
        ];

        return $pageNames[$type] ?? 'page';
    }

    protected function getDataKey($type)
    {
        $dataKeys = [
            'vehicle_bookings' => 'carBookings',
            'driver_bookings' => 'driverBookings',
            'liked_vehicles' => 'likedVehicles',
            'liked_drivers' => 'likedDrivers',
        ];

        return $dataKeys[$type] ?? 'data';
    }
}