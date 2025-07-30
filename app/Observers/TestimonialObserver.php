<?php

namespace App\Observers;

use App\Models\Testimonial;
use App\Traits\FileUploadTrait; // Import your trait

class TestimonialObserver
{
    /**
     * Handle the Testimonial "updating" event.
     * This will fire when an existing testimonial is being updated.
     *
     * @param  \App\Models\Testimonial  $testimonial
     * @return void
     */
    public function updating(Testimonial $testimonial): void
    {
        // Check if the 'image' attribute has been changed.
        if ($testimonial->isDirty('image')) {
            // Get the original path of the image before the update.
            $originalImage = $testimonial->getOriginal('image');

            // If there was an old image, delete it using our trait's static method.
            FileUploadTrait::deleteFile($originalImage);
        }
    }

    /**
     * Handle the Testimonial "deleted" event.
     * This will fire after a testimonial record has been deleted.
     *
     * @param  \App\Models\Testimonial  $testimonial
     * @return void
     */
    public function deleted(Testimonial $testimonial): void
    {
        // If the testimonial had an image, delete it from storage.
        FileUploadTrait::deleteFile($testimonial->image);
    }
}