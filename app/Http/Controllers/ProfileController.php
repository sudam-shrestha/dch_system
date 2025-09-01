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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    use FileUploadTrait;

    public function edit(Request $request)
    {
        $user = Auth::user();
        if ($user->role == 'driver' || $user->role == 'car_owner') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You are not allowed to view your profile.'], 403);
            }
            return redirect()->back()->with('warning', 'You are not allowed to view your profile.');
        }
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse|JsonResponse
    {
        try {
            Log::info('Starting profile update', ['user_id' => $request->user()->id]);

            $user = $request->user();
            $validated = $request->validated();

            if ($request->hasFile('profile_picture')) {
                Log::info('Profile picture upload attempted', [
                    'file_name' => $request->file('profile_picture')->getClientOriginalName(),
                    'size' => $request->file('profile_picture')->getSize(),
                ]);

                $filePath = $this->uploadFile(
                    $request->file('profile_picture'),
                    'profile_pictures',
                    $user->profile_picture
                );

                if ($filePath) {
                    Log::info('Profile picture uploaded', ['file_path' => $filePath]);
                    $validated['profile_picture'] = $filePath;
                } else {
                    Log::warning('File upload returned null path');
                    if ($request->expectsJson()) {
                        return response()->json(['message' => 'Failed to upload profile picture.'], 422);
                    }
                    return redirect()->route('profile.edit')->with('error-session', 'Failed to upload profile picture.');
                }
            }

            Log::info('Updating user with validated data', ['validated' => $validated]);
            $user->fill($validated);

            if ($user->isDirty('email')) {
                Log::info('Email changed, resetting email_verified_at');
                $user->email_verified_at = null;
            }

            Log::info('Starting user save');
            $startTime = microtime(true);
            $user->save();
            $endTime = microtime(true);
            Log::info('User saved successfully', [
                'user_id' => $user->id,
                'time_taken' => $endTime - $startTime,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Profile updated successfully!',
                    'profile_picture' => $user->profile_picture ? Storage::url($user->profile_picture) : null,
                ]);
            }

            return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            Log::error('Profile update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Failed to update profile: ' . $e->getMessage()], 500);
            }
            return redirect()->route('profile.edit')->with('error-session', 'Failed to update profile: ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request): RedirectResponse|JsonResponse
    {
        try {
            $validated = $request->validateWithBag('updatePassword', [
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'confirmed', 'min:8'],
            ]);

            Log::info('Starting password update', ['user_id' => $request->user()->id]);

            $user = $request->user();
            $user->password = bcrypt($validated['password']);
            $user->save();

            Log::info('Password updated successfully', ['user_id' => $user->id]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Password updated successfully!']);
            }

            return redirect()->route('profile.edit')->with('status', 'password-updated');
        } catch (\Exception $e) {
            Log::error('Password update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Failed to update password: ' . $e->getMessage()], 500);
            }
            return redirect()->route('profile.edit')->withErrors(['updatePassword' => 'Failed to update password.']);
        }
    }

    public function destroy(Request $request): RedirectResponse|JsonResponse
    {
        try {
            $request->validateWithBag('userDeletion', [
                'password' => ['required', 'current_password'],
            ]);

            Log::info('Starting user deletion', ['user_id' => $request->user()->id]);

            $user = $request->user();
            Auth::logout();
            $user->delete();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Log::info('User deleted successfully', ['user_id' => $user->id]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your account has been deleted successfully!']);
            }

            return Redirect::to('/')->with('info', 'Your account has been deleted successfully!');
        } catch (\Exception $e) {
            Log::error('User deletion failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Failed to delete account: ' . $e->getMessage()], 500);
            }
            return Redirect::back()->withErrors(['userDeletion' => 'Something went wrong! ' . $e->getMessage()]);
        }
    }
}