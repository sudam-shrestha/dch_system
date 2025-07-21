<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\CarBooking;
use App\Models\CarOwner;
use App\Models\Passenger;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Pratiksh\Nepalidate\Services\EnglishDate;
use RealRashid\SweetAlert\Facades\Alert;

class ReserveController extends Controller
{
    public $vehicle;
    public function book($id = null)
    {

        $vehicle = Vehicle::find($id);
        $this->vehicle = $vehicle;
        
        $types = VehicleType::all();
        // dd($type);
        return view('frontend.reservation', compact('vehicle', 'types'));
    }
    
    public function reserve(Request $request)
    {
       
      
        $validate =  $request->validate([
            'name' => 'required|max:55',
            'phone' => 'required|numeric|digits:10|unique:passengers',
            'source' => 'required|max:55',
            'destination' => 'required|max:55',
            'date' => 'required|date',
            'time' => 'required',
            'payment' => 'required|max:10',
            'no_of_passenger'=> 'required|numeric|max:50',
            'no_of_bag'=>'required|numeric|max:50',
            'payment'=>'required:max:50'
        ]);
        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        // $english = EnglishDate::create($request->date)->toAD();
        // return ($request->time . $english);
        $passenger = new Passenger();
        $passenger->name = $request->name;
        $passenger->phone = $request->phone;
        $passenger->from = $request->source;
        $passenger->to = $request->destination;
        $passenger->message = 'message';
        $passenger->no_of_passenger = $request->no_of_passenger;
        $passenger->booking_type = $request->booking_type;
        $passenger->save();

        $car_booking = new CarBooking();
        $car_booking->passenger_id = $passenger->id;
        $car_booking->car_owner_id = $vehicle->car_owner_id;
        $car_booking->vehicle_id = $vehicle->id;
        $car_booking->date = $request->date;
        $car_booking->departure_time = $request->time;
        $car_booking->from = $request->source;
        $car_booking->to = $request->destination;
        $car_booking->vehicle_type_id = $vehicle->vehicle_type_id;
        $car_booking->passenger_count = $request->no_of_passenger;
        $car_booking->bag_luggage_count = $request->no_of_passenger;
        $car_booking->payment_type = $request->payment;
        
        //status default pending
        $car_booking->save();
        Alert::success('Booking Successful', 'Booking request sent successfully');
        return redirect()->route('reservation');


        

    }
}
