<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Lunaweb\RecaptchaV3\Facades\RecaptchaV3;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
     public function store(LoginRequest $request): JsonResponse // <-- Change return type
    {
        // The LoginRequest class already validates email, password, and reCAPTCHA.
        // The authenticate() method will attempt to log the user in.
        // If it fails, it throws a ValidationException, which we will catch.

        try {
            $request->authenticate();

            $request->session()->regenerate();

            // On SUCCESS, return a JSON response
            return response()->json([
                'message' => 'Login successful! Redirecting...',
                'redirect' => session()->pull('url.intended', route('home', absolute: false))
            ]);

        } catch (ValidationException $e) {
            
            // On AUTHENTICATION FAILURE, catch the exception...
            // ...and return a JSON error response with a 422 status code.
            return response()->json([
                'message' => $e->getMessage(), // "These credentials do not match our records."
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->ajax()) {
            return response()->json(['redirect' => '/']);
        }

        return redirect('/');
    }


    /**
     * Destroy an authenticated session.
     */
    // public function destroy(Request $request): RedirectResponse
    // {
    //     Auth::guard('web')->logout();

    //     $request->session()->invalidate();

    //     $request->session()->regenerateToken();

    //     return redirect('/');
    // }
}
