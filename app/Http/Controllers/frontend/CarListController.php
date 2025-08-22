<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class CarListController extends Controller
{
    public function __construct()
    {
        $v_types = VehicleType::all();
        View::share(['v_types' => $v_types]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->fetchCars($request);
        }

        $cars = Vehicle::where('status', 'active')->paginate(6);
        $cars_found = Vehicle::where('status', 'active')->count();
        return view('frontend.car-list', compact('cars', 'cars_found'));
    }

    protected function fetchCars(Request $request)
    {
        $query = Vehicle::where('status', 'active');

        // Search by name or location
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhereJsonContains('location_range', $search);
            });
        }

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', '>=', (float) $request->input('rating'));
        }

        // Filter by vehicle type
        if ($request->filled('v_type')) {
            $query->where('vehicle_type_id', $request->input('v_type'));
        }

        // Filter by seat
        if ($request->filled('seat')) {
            $query->where('seat', $request->input('seat'));
        }

        // Filter by fuel type
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->input('fuel_type'));
        }

        // Filter by transmission
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->input('transmission'));
        }

        // Sorting
        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if ($sort === 'asc') {
                $query->orderBy('name', 'asc');
            } elseif ($sort === 'desc') {
                $query->orderBy('name', 'desc');
            }
        }

        // Paginate results
        $cars = $query->paginate(6)->appends($request->query());
        $cars_found = $query->count();

        return response()->json([
            'cars' => view('frontend.partials.car-list', compact('cars'))->render(),
            'pagination' => view('frontend.partials.pagination', compact('cars'))->render(),
            'cars_found' => $cars_found . ($cars_found === 1 ? ' car found' : ' cars found'),
        ]);
    }
}