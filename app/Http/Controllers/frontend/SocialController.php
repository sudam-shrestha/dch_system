<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Passenger;
use App\Models\User;
use App\Traits\FileUploadTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    use FileUploadTrait;

    /**
     * Redirect to Google for authentication.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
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

    /**
     * Handle Google callback and user creation/login.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function googleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->email)->first();
            if ($user) {
                Auth::login($user);
                return redirect()->route('home')->with('success', 'Login successfully!');
            }

            // Create new user
            $user = new User();
            $user->name = $googleUser->name;
            $user->email = $googleUser->email;

            // Fetch and store profile picture
            $imageContents = Http::get($googleUser->avatar)->body();
            $folder = 'profile_pictures';
            $path = $this->uploadFile($imageContents, $folder, null, 'public', 'jpg');

            if ($path) {
                $user->profile_picture = $path;
            }

            $user->password = Hash::make('password');
            $user->role = 'passenger';
            $user->email_verified_at = Carbon::now();
            $user->save();

            // Create passenger record
            $passenger = new Passenger();
            $passenger->user_id = $user->id;
            $passenger->name = $googleUser->name;
            $passenger->email = $googleUser->email;
            $passenger->save();

            Auth::login($user);
            return redirect()->route('home')->with('success', 'Login successfully!');
        } catch (\Exception $e) {
            Log::error('Google login failed', ['error' => $e->getMessage()]);
            return redirect()->route('home')->with('error', 'Failed to login with Google. Please try again.');
        }
    }

    /**
     * Redirect to GitHub for authentication.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function githubRedirect()
    {
        $clientId = config('services.github.client_id');
        $clientSecret = config('services.github.client_secret');
        $redirectUrl = config('services.github.redirect');

        if (!$clientId || !$clientSecret || !$redirectUrl) {
            return redirect()->back()->with('error', 'GitHub login is not configured. Please contact admin.');
        }

        return Socialite::driver('github')->redirect();
    }

    /**
     * Handle GitHub callback and user creation/login.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function githubCallback()
    {
        try {
            $githubUser = Socialite::driver('github')->user();

            $user = User::where('email', $githubUser->email)->first();
            if ($user) {
                Auth::login($user);
                return redirect()->route('home')->with('success', 'Login successfully!');
            }

            // Create new user
            $user = new User();
            $user->name = $githubUser->name ?? $githubUser->nickname;
            $user->email = $githubUser->email;

            // Fetch and store profile picture
            $imageContents = Http::get($githubUser->avatar)->body();
            $folder = 'profile_pictures';
            $path = $this->uploadFile($imageContents, $folder, null, 'public', 'jpg');

            if ($path) {
                $user->profile_picture = $path;
            }

            $user->password = Hash::make('password');
            $user->role = 'passenger';
            $user->email_verified_at = Carbon::now();
            $user->save();

            // Create passenger record
            $passenger = new Passenger();
            $passenger->user_id = $user->id;
            $passenger->name = $githubUser->name ?? $githubUser->nickname;
            $passenger->email = $githubUser->email;
            $passenger->save();

            Auth::login($user);
            return redirect()->route('home')->with('success', 'Login successfully!');
        } catch (\Exception $e) {
            Log::error('GitHub login failed', ['error' => $e->getMessage()]);
            return redirect()->route('home')->with('error', 'Failed to login with GitHub. Please try again.');
        }
    }
}