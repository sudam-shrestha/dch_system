<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\CarBooking;
use App\Models\Passenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Pratiksh\Nepalidate\Services\EnglishDate;

use function Laravel\Prompts\error;

class ReserveController extends Controller
{
    public function book(){
        return view('frontend.reservation');
    }

    public function reserve(Request $request){

     $validate =  $request->validate([
          'name'=>'required|max:55',
          'phone'=>'required|numeric|digits:10',
          'email'=>'required|email',
          'source'=>'required|max:55',
          'destination'=>'required|max:55',
          'date'=> 'required|date',
          'time'=> 'required|max:1',
          'payment'=> 'required|max:10'


      ]);

      $english = EnglishDate::create($request->date)->toAD(); 
      return($request->time . $english);

      $passenger = new Passenger();
      $passenger->name = $request->name;
      $passenger->phone = $request->phone;
      $passenger->name = $request->name;
      $passenger->name = $request->name;
      
    }
    public function inquiry_store(Request $request){
       
       $validated = $request->validate([
    'name' => 'required|string|max:255',
    'phone' => 'required|numeric|digits:10',
    'email' => 'required|email|max:255',
    'passengers' => 'required|numeric|min:1',
    'date' => 'required|date',
    'from' => 'required|string|max:255',
    'to' => 'required|string|max:255',
    'departure_time' => 'required',
    'vehicle_id' => 'required|exists:vehicles,id',
    'message' => 'nullable|string'
]);
$exists_date = CarBooking::where('vehicle_id', $validated['vehicle_id'])->where('status', 'booked')->whereDate('date', $validated['date'])->exists();
if($exists_date){
    return redirect()->back()->with('error', 'This date is already reserved. Please choose another date.');
}
if($validated['date'])
$user = Auth::user();

if(!$user){
return redirect()->route('login')->with('error', 'Please login first');
}
    $passenger = new Passenger();
    $passenger->name = $request->name;
    $passenger->phone = $request->phone;
    $passenger->email = $request->email;
    $passenger->no_of_passenger = $request->passengers;
    $passenger->message = $request->message;
    $passenger->from = $request->from;
    $passenger->to = $request->to;
    $passenger->user_id = $user->id;
    $passenger->save();

  
     
    $car_booking = new CarBooking();
    $car_booking->passenger_id = $passenger->id;
    $car_booking->car_owner_id = $request->car_owner_id;
    $car_booking->vehicle_id = $request->vehicle_id;
    $car_booking->vehicle_type_id = $request->vehicle_type_id;
    $car_booking->date = $request->date;
    $car_booking->departure_time = $request->departure_time;
    $car_booking->from = $request->from;
    $car_booking->to = $request->to;
    $car_booking->passenger_count = $request->passengers;
    $car_booking->payment_type = "online";
    $car_booking->status = 'pending';
    $car_booking->save();
    return redirect()->back()->with('success', 'Inquiry sent successfully');


   
    }
public function checkDateAvailability(Request $request)
    {
        try {
            $validated = $request->validate([
                'vehicle_id' => 'required|exists:vehicles,id',
                'date' => 'required|date|after_or_equal:today',
            ]);

            $exists_date = CarBooking::where('vehicle_id', $validated['vehicle_id'])
                ->where('status', 'booked')
                ->whereDate('date', $validated['date'])
                ->exists();

            return response()->json([
                'available' => !$exists_date,
                'message' => $exists_date ? 'This date is already reserved. Please choose another date.' : 'This date is available.'
            ]);
        } catch (\Exception $e) {
            Log::error('Date availability check error: ' . $e->getMessage());
            return response()->json(['error' => 'Error checking date availability.'], 500);
        }
    }

}
