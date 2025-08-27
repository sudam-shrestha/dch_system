<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\JsonResponse; // <-- Add this
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
      public function update(Request $request): RedirectResponse|JsonResponse // <-- 2. Update the return type
    {
        // This validation works perfectly for both AJAX and standard requests.
        // On an AJAX request, if validation fails, Laravel's exception handler
        // will automatically catch the ValidationException and return a 422 JSON response.
        // You don't need to change anything here.
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        // The database update logic is also the same.
        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        // 3. --- The Key Change: Conditional Response ---
        // Check if the incoming request is an AJAX request (expects a JSON response).
        if ($request->expectsJson()) {
            // If it is, return a JSON success response. Your JavaScript will handle this.
            return response()->json(['message' => 'Password updated successfully!']);
        }


        // If it's not an AJAX request, return the original redirect for browsers without JavaScript.
        return back()->with('status', 'password-updated');
        // return to_route('profile')->with('sucess','Password updated sucessfully!');
    }
}