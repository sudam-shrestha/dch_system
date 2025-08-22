<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class CarListController extends Controller
{
     public function __construct() {
        $v_types = VehicleType::all();
        View::share([
            'v_types'=> $v_types,
        ]);
    }
    public function index()
    {
        $cars = Vehicle::where('status','active')->paginate(6);
        $cars_found = Vehicle::where('status', 'active')->count();
        return view('frontend.car-list', compact('cars','cars_found'));
    }
    public function filter(Request $req)
    {
        // dd($req);
        $query = Vehicle::query();
        if ($req->filled('rating')) {
            $query->where('rating','like', '%'. (float)$req->rating .'%');
        }
        if($req->filled('v_type')){
            $query->where('vehicle_type_id',$req->v_type);
        }
        $cars = $query->paginate(6);
        $cars_found = $query->count();
        return view('frontend.car-list', compact('cars','cars_found'));   
    }
      public function sort(Request $req)
    {
        if ($req->filled('sort')) {
            $query = Vehicle::query();
            if ($req->sort === 'asc') { {
                   $query->orderBy('name', 'asc');
                }
            }
            if ($req->sort === 'desc') { {
                    $query->orderBy('name', 'desc');
                }
            }
            $cars = $query->paginate(6);
            $cars_found = Vehicle::where('status', 'active')->count();
            return view('frontend.car-list', compact('cars', 'cars_found'));
        }
        else
            return redirect()->route('cars.index');
    }
}
