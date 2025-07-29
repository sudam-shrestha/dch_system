<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Traits\FileUploadTrait;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    use FileUploadTrait;
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        $user = Auth::user();
          if ($user->role == 'driver' || $user->role == 'car_owner') {
            return redirect()->back()->with('warning', 'You are not allowed to view your profile.');
        }
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
public function update(ProfileUpdateRequest $request): RedirectResponse
{
    $user = $request->user();
    // $user->fill($request->validated());
    $validated = $request->validated();

   if ($request->hasFile('profile_picture')) {
            // Upload the new profile picture using the trait
            $filePath = $this->uploadFile(
                $request->file('profile_picture'),
                'profile_pictures',
                $user->profile_picture // Pass existing file path for deletion
            );

            if ($filePath) {
                $validated['profile_picture'] = $filePath; // Store the relative path
            }
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
  

    return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
}
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

      try{
          $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('info', 'Your account has been deleted successfully!');
      }catch(Exception  $e){
        return Redirect::back()->with('error-session', 'Something went wrong!'.$e->getMessage());
      }
    }
}
