<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class DriverListController extends Controller
{
    public function __construct()
    {
        $v_types = VehicleType::all();
        View::share(['v_types' => $v_types]);
    }

    public function index(Request $request)
    {
        $query = $this->buildQuery($request);
        $drivers = $query->paginate(6)->appends($request->all());
        $drivers_found = $query->count() . ($drivers->count() === 1 ? ' driver found' : ' drivers found');

        if ($request->ajax()) {
            return response()->json([
                'drivers' => view('frontend.partials.driver-list', compact('drivers'))->render(),
                'pagination' => view('frontend.partials.driver-pagination', compact('drivers'))->render(),
                'drivers_found' => $drivers_found,
            ], 200, [], JSON_PRETTY_PRINT);
        }

        return view('frontend.driver-list', compact('drivers', 'drivers_found'));
    }

    protected function buildQuery(Request $request)
    {
        $query = Driver::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('address', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('experience')) {
            $experience = $request->input('experience');
            if ($experience == '-1') {
                $query->whereRaw('CAST(experience AS UNSIGNED) < 1');
            } elseif ($experience == '3') {
                $query->whereRaw('CAST(experience AS UNSIGNED) BETWEEN 3 AND 5');
            } else {
                $query->whereRaw('CAST(experience AS UNSIGNED) >= ?', [$experience]);
            }
        }

        if ($request->filled('rating')) {
            $query->where('rating', '>=', (float) $request->input('rating'));
        }

        if ($request->filled('price_value')) {
            $query->where('price', '<=', (float) $request->input('price_value'));
        }

        if ($request->filled('v_type')) {
            $query->where('vehicle_type_id', $request->input('v_type'));
        }

        if ($request->filled('language')) {
            $query->whereJsonContains('language', $request->input('language'));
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

        return $query;
    }
}