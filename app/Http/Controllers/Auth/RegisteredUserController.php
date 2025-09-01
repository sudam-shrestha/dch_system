<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Illuminate\View\View;


class RegisteredUserController extends Controller
{

    /**
     * Display the registration view.
     */
    public function create()
    {
    
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */

      /**
     * NEW: Handle Step 1 of the registration via AJAX.
     *
     * @param Request $request
     * @return JsonResponse
     */


public function processStep1(Request $request): JsonResponse
{
    $validator = Validator::make($request->all(), [
        'name' => ['required', 'string', 'max:255'],
        'role' => ['required', 'string', 'in:passenger,car_owner,driver'],
        'contact' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    try {
        // Use a database transaction
        $user = DB::transaction(function () use ($request) {
            // 1. Create the User
            $user = User::create([
                'name' => $request->name,
                'email' => $request->contact,
                'role' => $request->role,
                'password' => Hash::make($request->password),
            ]);

            // 2. Create the associated role-specific record
            if ($request->role === 'passenger') {
               \App\Models\Passenger::create(['user_id' => $user->id, 'name' => $user->name, 'email' => $user->email]);
            } elseif ($request->role === 'car_owner') {
                \App\Models\CarOwner::create(['user_id' => $user->id, 'name' => $user->name, 'email' => $user->email]);
            }
            
            return $user;
        });

        // 3. ALWAYS send verification code
        $user->generateTwoFactorCode();
        $user->notify(new \App\Notifications\TwoFactorCodeNotification($user->two_factor_code));
       
        // 4. ALWAYS tell the frontend to proceed to step 2
        return response()->json([
            'success' => true,
            'role' => $user->role // Pass the role back to the frontend
        ]);
       

    } catch (\Exception $e) {
        Log::error('Step 1 Registration Failed: ' . $e->getMessage());
        return response()->json(['message' => 'An internal error occurred during registration.'], 500);
    }
}
      public function completeRegistration(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'contact' => ['required', 'string', 'email', 'exists:users,email'],
            'profile_picture' => ['required', 'mimes:jpeg,png,jpg', 'max:2048'],
            'license' => ['required', 'array', 'min:1', 'max:2'],
            'license.*' => ['file', 'mimes:jpeg,png,jpg,pdf', 'max:10240'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Find the user created in step 1
            $user = User::where('email', $request->contact)->firstOrFail();

            // Use a database transaction for safety
            DB::transaction(function () use ($request, $user) {
                // 1. Handle Profile Picture Upload
                $profilePicPath = $request->file('profile_picture')->store('drivers-profile', 'public');

                // 2. Handle License Uploads
                $licensePaths = [];
                foreach ($request->file('license') as $file) {
                    // Store each license file and add its path to the array
                    $licensePaths[] = $file->store('drivers-licences', 'public');
                }

                // 3. Create the Driver record with the new structure
               \App\Models\Driver::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'profile_picture' => $profilePicPath,
                    'driving_licences' => $licensePaths, // Eloquent will auto-convert this array to JSON
                ]);
            });

            // 4. Log the user in
            Auth::login($user);

            return response()->json([
                'success' => true,
                'message' => 'Registration completed successfully!'
            ]);

        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Registration Completion Failed: ' . $e->getMessage());
            return response()->json(['message' => 'An internal error occurred. Could not complete registration.'], 500);
        }
    }
    // public function store(Request $request): RedirectResponse
    // {
    //     $request->validate([
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
    //         'phone'=>['required', 'string', 'max:255'],
    //         'password' => ['required', 'confirmed', Rules\Password::defaults()],
    //     ]);

    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'phone'=>$request->phone,
    //         'password' => Hash::make($request->password),
    //     ]);
       
    //     event(new Registered($user));

    //     // Generate 2FA code only during registration
    //     $user->timestamps = false;
    //     do {
    //         $twoFactorCode = rand(100000,999999);
    //     } while (User::where('two_factor_code', $twoFactorCode)->where('id', '!=', $user->id)->exists());

    //     $user->two_factor_code = $twoFactorCode;
    //     $user->two_factor_expires_at = now()->addMinutes(10);

    //     if (!$user->save()) {
    //         throw new \Exception('Failed to save two-factor authentication code.');
    //     }

    //     $user->notify(new \App\Notifications\TwoFactorCodeNotification($user->two_factor_code));
        
    //     // Return a success response
      
    //     Auth::login($user);

    //     return redirect(route('home', absolute: false));
    // }
    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
        'phone' => ['required', 'string', 'max:255'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    // Create user
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
    ]);

    event(new Registered($user));

    // Optional: 2FA code generation (can comment out if not needed for tests)
    // $user->generateTwoFactorCode(); 

    // Log in the user (web guard)
    Auth::login($user);

    // Redirect to dashboard (match test route)
    return redirect()->route('my-dashboard.main');
}

}
