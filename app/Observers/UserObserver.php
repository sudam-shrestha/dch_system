<?php

namespace App\Observers;

use App\Models\User;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UserObserver
{
    use FileUploadTrait;

    /**
     * Handle the User "created" event.
     *
     * @param \App\Models\User $user
     * @return void
     */
    public function created(User $user): void
    {
        // Handle profile picture upload if provided during user creation
        if (request()->hasFile('profile_picture')) {
            $file = request()->file('profile_picture');
            $folder = 'profile_pictures'; // Define the storage folder
            $path = $this->uploadFile($file, $folder);

            if ($path) {
                $user->update(['profile_picture' => $path]);
                Log::info('Profile picture uploaded for new user', [
                    'user_id' => $user->id,
                    'path' => $path
                ]);
            } else {
                Log::warning('Failed to upload profile picture for new user', [
                    'user_id' => $user->id
                ]);
            }
        }
    }

    /**
     * Handle the User "updated" event.
     *
     * @param \App\Models\User $user
     * @return void
     */
    public function updated(User $user): void
    {
        // Handle profile picture update if a new file is provided
        if (request()->hasFile('profile_picture')) {
            $file = request()->file('profile_picture');
            $folder = 'profile_pictures';
            $existingFile = $user->getOriginal('profile_picture'); // Get the original profile picture path
            $path = $this->uploadFile($file, $folder, $existingFile);

            if ($path) {
                $user->update(['profile_picture' => $path]);
                Log::info('Profile picture updated for user', [
                    'user_id' => $user->id,
                    'new_path' => $path,
                    'old_path' => $existingFile
                ]);
            } else {
                Log::warning('Failed to update profile picture for user', [
                    'user_id' => $user->id
                ]);
            }
        }
    }

    /**
     * Handle the User "deleted" event.
     *
     * @param \App\Models\User $user
     * @return void
     */
    public function deleted(User $user): void
    {
        // Delete the profile picture when the user is deleted
        if ($user->profile_picture) {
            $filePath = ltrim(parse_url($user->profile_picture, PHP_URL_PATH), '/') ?: $user->profile_picture;
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
                Log::info('Profile picture deleted for user', [
                    'user_id' => $user->id,
                    'path' => $filePath
                ]);
            }
        }
    }

    /**
     * Handle the User "restored" event.
     *
     * @param \App\Models\User $user
     * @return void
     */
    public function restored(User $user): void
    {
        // Optionally handle restoration logic (e.g., log restoration)
        Log::info('User restored', ['user_id' => $user->id]);
    }

    /**
     * Handle the User "force deleted" event.
     *
     * @param \App\Models\User $user
     * @return void
     */
    public function forceDeleted(User $user): void
    {
        // Ensure profile picture is deleted on force delete
        if ($user->profile_picture) {
            $filePath = ltrim(parse_url($user->profile_picture, PHP_URL_PATH), '/') ?: $user->profile_picture;
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
                Log::info('Profile picture force deleted for user', [
                    'user_id' => $user->id,
                    'path' => $filePath
                ]);
            }
        }
    }
}