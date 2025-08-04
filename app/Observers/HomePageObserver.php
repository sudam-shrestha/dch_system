<?php

namespace App\Observers;

use App\Models\HomePage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class HomePageObserver
{
    /**
     * Handle the HomePage "updated" event.
     * This now correctly handles changes to multi-image fields.
     *
     * @param \App\Models\HomePage $homePage
     * @return void
     */
    public function updated(HomePage $homePage): void
    {
        // Define the fields we need to check
        $fileFields = [
            'hero_images',        // Multiple images
            'why_us_images',      // Multiple images
            'register_cta_image', // Single image
        ];

        foreach ($fileFields as $field) {
            // Check if this specific field was changed during the update
            if ($homePage->isDirty($field)) {
                $originalValue = $homePage->getOriginal($field);
                $newValue = $homePage->getAttribute($field);

                // Convert both old and new values to arrays to be comparable.
                $oldFiles = $this->getArrayOfPaths($originalValue);
                $newFiles = $this->getArrayOfPaths($newValue);

                // Find the files that were in the old list but are not in the new list.
                // This is the key change to prevent deleting all images.
                $filesToDelete = array_diff($oldFiles, $newFiles);

                if (!empty($filesToDelete)) {
                    // Pass only the files that actually need to be deleted.
                    $this->performDeletion($filesToDelete);
                }
            }
        }
    }

    /**
     * Handle the HomePage "deleted" event.
     * This fires AFTER a record has been deleted from the database.
     *
     * @param \App\Models\HomePage $homePage
     * @return void
     */
    public function deleted(HomePage $homePage): void
    {
        // When the entire record is deleted, we delete ALL associated files.
        // This logic remains correct.
        $this->performDeletion($homePage->hero_images);
        $this->performDeletion($homePage->why_us_images);
        $this->performDeletion($homePage->register_cta_image);
    }

    /**
     * A helper to normalize a value (string, JSON, array, null) into a simple array of paths.
     *
     * @param string|array|null $value
     * @return array
     */
    private function getArrayOfPaths(string|array|null $value): array
    {
        if (is_null($value)) {
            return [];
        }
        if (is_array($value)) {
            return $value;
        }
        // It's a string, so try to decode JSON. If that fails, it's a single path.
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [$value];
    }

    /**
     * A private helper method that performs the actual file deletion on storage.
     *
     * @param string|array|null $paths
     * @param string $disk
     * @return void
     */
    private function performDeletion(string|array|null $paths, string $disk = 'public'): void
    {
        // Use our helper to ensure we're always working with an array.
        $filesToDelete = $this->getArrayOfPaths($paths);

        if (empty($filesToDelete)) {
            return;
        }

        foreach ($filesToDelete as $path) {
            if (empty($path) || !is_string($path)) {
                continue;
            }

            // Path cleaning for robustness (handles full URLs vs relative paths)
            $relativePath = ltrim(parse_url($path, PHP_URL_PATH), '/');
            if (strpos($relativePath, 'storage/') === 0) {
               $relativePath = substr($relativePath, strlen('storage/'));
            }

            if (Storage::disk($disk)->exists($relativePath)) {
                Storage::disk($disk)->delete($relativePath);
                Log::info('Deleted file on update/delete: ' . $relativePath);
            }
        }
    }
}