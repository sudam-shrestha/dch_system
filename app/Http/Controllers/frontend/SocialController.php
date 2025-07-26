<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Passenger;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    //
    public function googleRedirect(){
        return Socialite::driver('google')->redirect();
    }
    public function googleCallback(){
        $googleUser = Socialite::driver('google')->user();
        
        $user = User::where('email', $googleUser->email)->first();
        if($user){
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Login successfully!');
        }
        if($user == null){
            $user = new User();
            $user->name = $googleUser->name;
            $user->email = $googleUser->email;
            $user->password = Hash::make('password');
            $user->role = 'passenger';
            $user->email_verified_at = Carbon::now();
            $user->save();
           
            $passenger = new Passenger();
            $passenger->user_id = $user->id;
            $passenger->name = $googleUser->name;
            $passenger->email = $googleUser->email;
            $passenger->save();
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Login successfully!');



        }

    }
     public function githubRedirect(){
        return Socialite::driver('github')->redirect();

    }
    public function githubCallback(){

        $githubUser = Socialite::driver('github')->user();
        $user = User::where('email', $githubUser->email)->first();
        if($user){
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Login successfully!');
        }
        if($user == null){
            $user = new User();
            $user->name =  $githubUser->name || $githubUser->nickname;
            $user->email = $githubUser->email;
            $user->password = Hash::make('password');
            $user->role = 'passenger';
            $user->email_verified_at = Carbon::now();
            $user->save();
           
            $passenger = new Passenger();
            $passenger->user_id = $user->id;
            $passenger->name = $githubUser->name;
            $passenger->email = $githubUser->email;
            $passenger->save();
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Login successfully!');
        }
    }
}
