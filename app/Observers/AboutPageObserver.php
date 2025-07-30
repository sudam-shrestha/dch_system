<?php

namespace App\Observers;

use App\Models\AboutPage;
use App\Models\AboutTeamMember;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AboutPageObserver
{
    /**
     * Handle the AboutPage "updated" event.
     */
    public function updated(AboutPage $aboutPage): void
    {
        // Handle CEO image updates
        if ($aboutPage->isDirty('CEO_image') && $aboutPage->getOriginal('CEO_image')) {
            Storage::disk('public')->delete($aboutPage->getOriginal('CEO_image'));
            Log::info('Deleted old CEO image: ' . $aboutPage->getOriginal('CEO_image'));
        }

        // Handle team member image updates
        foreach ($aboutPage->teamMembers as $teamMember) {
            if ($teamMember->isDirty('image') && $teamMember->getOriginal('image')) {
                Storage::disk('public')->delete($teamMember->getOriginal('image'));
                Log::info('Deleted old team member image: ' . $teamMember->getOriginal('image'));
            }
        }
    }

    /**
     * Handle the AboutPage "deleted" event.
     */
    public function deleted(AboutPage $aboutPage): void
    {
        // Handle CEO image deletion
        if ($aboutPage->CEO_image) {
            Storage::disk('public')->delete($aboutPage->CEO_image);
            Log::info('Deleted CEO image on record deletion: ' . $aboutPage->CEO_image);
        }

        // Handle team member image deletions
        foreach ($aboutPage->teamMembers as $teamMember) {
            if ($teamMember->image) {
                Storage::disk('public')->delete($teamMember->image);
                Log::info('Deleted team member image on record deletion: ' . $teamMember->image);
            }
        }
    }
}