<?php

namespace App\Observers;

use App\Models\AboutPage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AboutPageObserver
{
    /**
     * Handle the AboutPage "updated" event.
     */
    public function updated(AboutPage $aboutPage): void
    {
        if ($aboutPage->isDirty('CEO_image') && $aboutPage->getOriginal('CEO_image')) {
            Storage::disk('public')->delete($aboutPage->getOriginal('CEO_image'));
            Log::info('Deleted old CEO image: ' . $aboutPage->getOriginal('CEO_image'));
        }
    }

    /**
     * Handle the AboutPage "deleted" event.
     */
    public function deleted(AboutPage $aboutPage): void
    {
        if ($aboutPage->CEO_image) {
            Storage::disk('public')->delete($aboutPage->CEO_image);
            Log::info('Deleted CEO image on record deletion: ' . $aboutPage->CEO_image);
        }
    }
}