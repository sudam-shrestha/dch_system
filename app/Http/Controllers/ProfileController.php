<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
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
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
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
    $user->fill($request->validated());

    if ($request->hasFile('profile_picture')) {
        // Delete old picture
        if ($user->profile_picture) {
            Log::info('Attempting to delete old profile picture: ' . $user->profile_picture);
            // Check if the path is valid (not a temporary path)
            if (!str_contains($user->profile_picture, 'AppData\Local\Temp')) {
                try {
                    Storage::disk('public')->delete($user->profile_picture);
                    Log::info('Successfully deleted old profile picture: ' . $user->profile_picture);
                } catch (\Exception $e) {
                    Log::error('Failed to delete old profile picture: ' . $user->profile_picture . ' | Error: ' . $e->getMessage());
                }
            } else {
                Log::warning('Skipping deletion of invalid profile picture path: ' . $user->profile_picture);
            }
        }

        // Upload new picture
        $file = $request->file('profile_picture');
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . Str::random(8) . '.' . $extension;
        $directory = 'profile_pictures';

        $newPath = $file->storeAs($directory, $filename, 'public');
        Log::info('Saving new profile picture path: ' . $newPath);
        $user->profile_picture = $newPath;
    }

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
