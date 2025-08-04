<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\CarBooking;
use App\Models\DriverBooking;
use App\Models\CarOwner;
use App\Models\Passenger;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
    public function driver_booking_store()
    {

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first');
        }
        if ($user->role == 'driver' || $user->role == 'car_owner') {
            return redirect()->back()->with('warning', 'You are not allowed to book a driver.');
        }
        $validated = request()->validate([
            'passenger_id' => 'required|exists:passengers,id',
            'driver_id' => 'required|exists:drivers,id',
            'date' => 'required|date',
            'departure_time' => 'required',
            'finish_time' => 'nullable',
            'from' => 'required',
            'to' => 'required',
            'payment_type' => 'required|string|in:cash,online',
            'booking_type' => 'required|string|in:one-way,round-trip,tour',
            'notes' => 'nullable|string',
        ]);
        $exists_date = DriverBooking::where('driver_id', $validated['driver_id'])->where('status', 'booked')->whereDate('date', $validated['date'])->exists();
        if ($exists_date) {
            return redirect()->back()->with('error', 'This date is already reserved. Please choose another date.');
        }
        try {
            $driver_booking = new DriverBooking();
            $driver_booking->driver_id = $validated['driver_id'];
            $driver_booking->passenger_id = $validated['passenger_id'];
            $driver_booking->date = $validated['date'];
            $driver_booking->departure_time = $validated['departure_time'];
            $driver_booking->finish_time = $validated['finish_time'] ?? null;
            $driver_booking->from = $validated['from'];
            $driver_booking->to = $validated['to'];
            $driver_booking->payment_type = $validated['payment_type'];
            $driver_booking->booking_type = $validated['booking_type'];
            $driver_booking->notes = $validated['notes'];
            $driver_booking->status = 'pending';
            $driver_booking->save();
            return redirect()->back()->with('success', 'Driver booking request sent successfully');
        } catch (\Exception $e) {

            return redirect()->back()->with('error-session', 'Failed to create driver booking' . $e->getMessage());
        }
    }
    public function vehicle_booking_store(Request $request)
    {
        $user = Auth::user();
        if ($user->role == 'driver' || $user->role == 'car_owner') {
            return redirect()->back()->with('warning', 'You are not allowed to book a vehicle.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'passengers' => 'required|numeric|min:1',
            'date' => 'required|date',
            'from' => 'required|string|max:255',
            'to' => 'required|string|max:255',
            'departure_time' => 'required',
            'luggages' => 'required|numeric|min:1',
            'notes' => 'nullable|string',
            'passenger_id' => 'required|exists:passengers,id',
            'car_owner_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'vehicle_type_id' => 'required|exists:vehicle_types,id',

        ]);

      
        $exists_date = CarBooking::where('vehicle_id', $validated['vehicle_id'])->where('status', 'booked')->whereDate('date', $validated['date'])->exists();
        if ($exists_date) {
            return redirect()->back()->with('error', 'This date is already reserved. Please choose another date.');
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first');
        }

        try {
            $car_booking = new CarBooking();
            $car_booking->booking_full_name = $validated['name'];
            $car_booking->passenger_id = $validated['passenger_id'];
            $car_booking->car_owner_id = $validated['car_owner_id'];
            $car_booking->vehicle_id = $validated['vehicle_id'];
            $car_booking->vehicle_type_id = $validated['vehicle_type_id'];
            $car_booking->date = $validated['date'];
            $car_booking->departure_time = $validated['departure_time'];
            $car_booking->from = $validated['from'];
            $car_booking->to = $validated['to'];
            $car_booking->bag_luggage_count = $validated['luggages'];
            $car_booking->passenger_count = $validated['passengers'];
            $car_booking->payment_type = "online";
            $car_booking->status = "pending";
            $car_booking->notes = $request->notes;
            $car_booking->save();

            return redirect()->back()->with('success', 'Booking Request sent successfully');
        } catch (\Exception $e) {
            Log::error($e);
            return redirect()->back()->with('error-session', 'Something went wrong' . $e->getMessage());
        }

    }
}
