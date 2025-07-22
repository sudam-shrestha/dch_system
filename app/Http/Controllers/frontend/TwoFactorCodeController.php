<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TwoFactorCodeController extends Controller
{
    //
      


 public function verifyCodeApi(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
          'contact' => ['required', 'email'],
        'code' => ['required', 'string', 'digits:6'],
        ]);

          if ($validator->fails()) {
        // This will return the "The code field is required." message if empty
        return response()->json(['errors' => $validator->errors()], 422);
    }

        // Find the user by the email provided from step 1
        $user = User::where('email', $request->contact)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        if ($user->two_factor_expires_at < now()) {
            return response()->json(['message' => 'Code has expired. Please request a new one.'], 422);
        }

        if ($user->two_factor_code !== $request->code) {
            return response()->json(['message' => 'Invalid verification code.'], 422);
        }

        // If you want to mark email as verified upon code entry
        $user->email_verified_at = now();
        $user->clearTwoFactorCode(); // This clears the code and expiry

         Auth::login($user);
        
        // Note: We don't log the user in until the final step.

        return response()->json(['success' => true, 'message' => 'Code verified successfully.']);
    }
     public function resendApi(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'contact' => ['required', 'email', 'exists:users,email'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $user = User::where('email', $request->contact)->firstOrFail();

            // Generate a NEW code and save it.
            // Your existing generateTwoFactorCode() method already does this.
            $user->generateTwoFactorCode();

            // Send the new code via the notification
            $user->notify(new \App\Notifications\TwoFactorCodeNotification($user->two_factor_code));

            return response()->json([
                'success' => true,
                'message' => 'A new verification code has been sent to your email.'
            ]);

        } catch (\Exception $e) {
            Log::error('Resend Code Failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to resend the code. Please try again later.'], 500);
        }
    }

}
