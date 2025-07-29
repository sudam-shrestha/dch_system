<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

trait FileUploadTrait
{
    /**
     * Upload a file to a specific folder and optionally delete the old file.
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
     * Get the URL of the uploaded file.
     *
     * @param string $path
     * @param string $disk
     * @return string
     */
   
}