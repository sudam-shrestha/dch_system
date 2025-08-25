<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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

        $query = Vehicle::where('status', 'active');
        $cars = $query->paginate(6);
        $cars_found = $query->count() . ($cars->count() === 1 ? ' car found' : ' cars found');
        return view('frontend.car-list', compact('cars', 'cars_found'));
    }

    protected function fetchCars(Request $request)
    {
        try {
            $query = Vehicle::query();

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhereJsonContains('location_range', $search);
                });
            }

            if ($request->filled('rating')) {
                $query->where('rating', '>=', (float) $request->input('rating'));
            }

            if ($request->filled('v_type')) {
                $query->where('vehicle_type_id', $request->input('v_type'));
            }

            if ($request->filled('seat')) {
                $query->where('seat', $request->input('seat'));
            }

            if ($request->filled('fuel_type')) {
                $query->where('fuel_type', $request->input('fuel_type'));
            }

            if ($request->filled('transmission')) {
                $query->where('transmission', $request->input('transmission'));
            }

            if ($request->filled('price_value')) {
                $query->where('price', '<=', (float) $request->input('price_value'));
            }

            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            } else {
                $query->where('status', 'active');
            }

            if ($request->filled('sort')) {
                $sort = $request->input('sort');
                if ($sort === 'asc') {
                    $query->orderBy('name', 'asc');
                } elseif ($sort === 'desc') {
                    $query->orderBy('name', 'desc');
                }
            }

            $cars = $query->paginate(6)->appends($request->all());
            $cars_found = $query->count() . ($cars->count() === 1 ? ' car found' : ' cars found');

            return response()->json([
                'cars' => view('frontend.partials.car-list', compact('cars'))->render(),
                'pagination' => view('frontend.partials.pagination', compact('cars'))->render(),
                'cars_found' => $cars_found,
            ], 200, [], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            Log::error('CarListController::fetchCars Error: ' . $e->getMessage() . ' on line ' . $e->getLine());
            return response()->json(['error' => 'An error occurred while filtering cars.'], 500);
        }
    }
}
