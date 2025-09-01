<?php

namespace App\Observers;

use App\Models\Driver;
use Illuminate\Support\Facades\Storage;

class DriverObserver
{
    /**
     * Handle the Driver "created" event.
     */
    public function created(Driver $driver): void
    {
        //
    }

    /**
     * Handle the Driver "updated" event.
     */
 public function updated(Driver $driver): void
    {
        // --- Handle Driving Licence Change ---
        $originalLicense = $driver->getOriginal('driving_licence');
        // Check if the licence was changed AND if there was an old one to delete.
        if ($originalLicense && $originalLicense !== $driver->driving_licence) {
            Storage::disk('public')->delete($originalLicense);
        }

        // --- Handle Profile Picture Change ---
        $originalProfile = $driver->getOriginal('profile_picture');
        // Check if the profile picture was changed AND if there was an old one to delete.
        if ($originalProfile && $originalProfile !== $driver->profile_picture) {
            Storage::disk('public')->delete($originalProfile);
        }
    }
    /**
     * Handle the Driver "deleted" event.
     */
    public function deleted(Driver $driver): void
    {
        // Delete the driving licence if it exists.
        if (! empty($driver->driving_licence)) {
            Storage::disk('public')->delete($driver->driving_licence);
        }

        // Delete the profile picture if it exists.
        if (! empty($driver->profile_picture)) {
            Storage::disk('public')->delete($driver->profile_picture);
        }
    }

    /**
     * Handle the Driver "restored" event.
     */
    public function restored(Driver $driver): void
    {
        //
    }

    /**
     * Handle the Driver "force deleted" event.
     */
    public function forceDeleted(Driver $driver): void
    {
        //
    }
}
