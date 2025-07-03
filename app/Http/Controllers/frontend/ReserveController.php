<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Passenger;
use Illuminate\Http\Request;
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
}
