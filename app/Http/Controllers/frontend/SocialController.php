<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Passenger;
use App\Models\User;
use Carbon\Carbon;
use Faker\Core\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class SocialController extends Controller
{
    //
    public function googleRedirect()
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');
        $redirectUrl = config('services.google.redirect');

        if (!$clientId || !$clientSecret || !$redirectUrl) {
            return redirect()->back()->with('error', 'Google login is not configured. Please contact admin.');
        }

        return Socialite::driver('google')->redirect();
    }
    public function googleCallback()
    {

        $googleUser = Socialite::driver('google')->user();

        $user = User::where('email', $googleUser->email)->first();
        if ($user) {
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Login successfully!');
        }
        if ($user == null) {
            $user = new User();
            $user->name = $googleUser->name;
            $user->email = $googleUser->email;
             // Fetch the image content from the Google avatar URL
            $imageContents = Http::get($googleUser->avatar)->body();

            // Generate a unique filename
            $filename = 'profile_' . Str::random(15) . '.jpg';

            // Save to storage/app/public/profile_pictures
            Storage::disk('public')->put('profile_pictures/' . $filename, $imageContents);

            // Save path to the user's profile_picture column
            $user->profile_picture = 'profile_pictures/' . $filename;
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
    public function githubRedirect()
    {
        $clientId = config('services.github.client_id');
        $clientSecret = config('services.github.client_secret');
        $redirectUrl = config('services.github.redirect');

        if (!$clientId || !$clientSecret || !$redirectUrl) {
            return redirect()->back()->with('error', 'Github login is not configured. Please contact admin.');
        }
        return Socialite::driver('github')->redirect();
    }
    public function githubCallback()
    {

        $githubUser = Socialite::driver('github')->user();
        $user = User::where('email', $githubUser->email)->first();
        if ($user) {
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Login successfully!');
        }
        if ($user == null) {
            $user = new User();
            $user->name =  $githubUser->name || $githubUser->nickname;
            $user->email = $githubUser->email;

            // Fetch the image content from the GitHub avatar URL
            $imageContents = Http::get($githubUser->avatar)->body();

            // Generate a unique filename
            $filename = 'profile_' . Str::random(15) . '.jpg';

            // Save to storage/app/public/profile_pictures
            Storage::disk('public')->put('profile_pictures/' . $filename, $imageContents);

            // Save path to the user's profile_picture column
            $user->profile_picture = 'profile_pictures/' . $filename;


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
