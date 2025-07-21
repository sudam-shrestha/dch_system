<?php

namespace App\Observers;

use App\Models\Vehicle;
use Illuminate\Support\Facades\Storage;

class VehicleObserver
{
    /**
     * Handle the Vehicle "created" event.
     */
    public function created(Vehicle $vehicle): void
    {
        //
    }

    /**
     * Handle the Vehicle "updated" event.
     */
 public function updated(Vehicle $vehicle): void
    {
        // Get the original array of pictures before the update.
        // Use the null-coalescing operator (??) to default to an empty array if it was null.
        $originalPictures = $vehicle->getOriginal('pictures') ?? [];

        // Get the current array of pictures.
        $currentPictures = $vehicle->pictures ?? [];

        // Determine which files were removed by comparing the original list to the new one.
        // array_diff() returns an array containing all the entries from the first array
        // that are not present in the second array.
        $filesToDelete = array_diff($originalPictures, $currentPictures);

        // If there are files to delete, loop through and delete them from storage.
        if (!empty($filesToDelete)) {
            foreach ($filesToDelete as $path) {
                Storage::disk('public')->delete($path);
            }
        }
    }


    /**
     * Handle the Vehicle "deleted" event.
     */
    public function deleted(Vehicle $vehicle): void
    {
        // This logic will run AFTER the vehicle is deleted from the database.

        // Check if the 'pictures' attribute is not null and is an array
        if (is_array($vehicle->pictures)) {
            // Loop through the array of picture paths
            foreach ($vehicle->pictures as $path) {
                // Use the Storage facade to delete the file from the 'public' disk
                Storage::disk('public')->delete($path);
            }
        }
    }


    /**
     * Handle the Vehicle "restored" event.
     */
    public function restored(Vehicle $vehicle): void
    {
        //
    }

    /**
     * Handle the Vehicle "force deleted" event.
     */
    public function forceDeleted(Vehicle $vehicle): void
    {
        //
    }
}
