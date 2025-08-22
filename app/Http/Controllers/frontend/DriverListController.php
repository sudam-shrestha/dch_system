<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class DriverListController extends Controller

{
    public function __construct()
    {
        $v_types = VehicleType::all();
        View::share([
            'v_types' => $v_types,
        ]);
    }
    public function index()
    {
        $drivers = Driver::paginate(6);
        $drivers_found = Driver::where('status', 'active')->count();
        return view('frontend.driver-list', compact('drivers', 'drivers_found'));
    }
    public function filter(Request $req)
    {
        // dd($req);
        $query = Driver::query();
        if ($req->filled('experience')) {
            $query->where('experience', 'like', '%' . $req->experience . '%');
        }
        if ($req->filled('rating')) {
            $query->where('rating', 'like', '%' . (float)$req->rating . '%');
        }

        $drivers = $query->paginate(6);
        $drivers_found = $query->count();
        return view('frontend.driver-list', compact('drivers', 'drivers_found'));
    }
    public function sort(Request $req)
    {
        if ($req->filled('sort')) {
            $query = Driver::query();
            if ($req->sort === 'asc') { {
                   $query->orderBy('name', 'asc');
                }
            }
            if ($req->sort === 'desc') { {
                    $query->orderBy('name', 'desc');
                }
            }
            $drivers = $query->paginate(6);
            $drivers_found = Driver::where('status', 'active')->count();
            return view('frontend.driver-list', compact('drivers', 'drivers_found'));
        }
        else
            return redirect()->route('drivers.index');
    }
}
