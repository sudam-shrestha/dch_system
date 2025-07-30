<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

trait FileUploadTrait
{
    /**
     * Upload a file to a specific folder and optionally delete the old file.
     * (This method remains unchanged from your original)
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @param string|null $existingFile
     * @param string $disk
     * @return string|null
     */
    public function uploadFile($file, $folder, $existingFile = null, $disk = 'public')
    {
        if (!$file instanceof UploadedFile) {
            Log::error('Invalid file provided', ['file' => $file]);
            return $existingFile;
        }

        // Delete the existing file if it exists
        if ($existingFile) {
            $existingFilePath = ltrim(parse_url($existingFile, PHP_URL_PATH), '/') ?: $existingFile;
            if (Storage::disk($disk)->exists($existingFilePath)) {
                Storage::disk($disk)->delete($existingFilePath);
            }
        }

        // Generate a unique file name
        $fileName = uniqid('', true) . '.' . $file->getClientOriginalExtension();

        // Store the file in the specified folder on the given disk
        Log::info('Storing file', ['folder' => $folder, 'fileName' => $fileName, 'disk' => $disk]);
        $path = $file->storeAs($folder, $fileName, $disk);

        // Log the result
        Log::info('Stored file path', ['path' => $path]);

        // Return the relative path to the file
        return $path ? $folder . '/' . $fileName : null;
    }

    /**
     * [NEW METHOD] Delete a file from the specified disk.
     * This is what the observer will use.
     *
     * @param string|null $path The path to the file relative to the disk's root.
     * @param string $disk The disk the file is stored on.
     * @return void
     */
    public static function deleteFile(?string $path, string $disk = 'public'): void
    {
        if (empty($path)) {
            return;
        }

        // The path from the DB might be a full URL (e.g. from an accessor).
        // We only need the relative path for the Storage facade.
        $relativePath = ltrim(parse_url($path, PHP_URL_PATH), '/');

        // If the path starts with 'storage/', remove it, as Storage::disk('public')
        // already looks inside the 'storage/app/public' directory.
        if (strpos($relativePath, 'storage/') === 0) {
            $relativePath = substr($relativePath, strlen('storage/'));
        }

        if (Storage::disk($disk)->exists($relativePath)) {
            Storage::disk($disk)->delete($relativePath);
            Log::info('Successfully deleted file via observer', ['path' => $relativePath, 'disk' => $disk]);
        } else {
            Log::warning('Observer tried to delete a file that does not exist', [
                'path' => $relativePath,
                'disk' => $disk
            ]);
        }
    }
}