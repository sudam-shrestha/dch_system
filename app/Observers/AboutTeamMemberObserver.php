<?php

namespace App\Observers;

use App\Models\AboutTeamMember;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AboutTeamMemberObserver
{
    /**
     * Handle the AboutTeamMember "updated" event.
     */
    public function updated(AboutTeamMember $teamMember): void
    {
        if ($teamMember->isDirty('image') && $teamMember->getOriginal('image')) {
            Storage::disk('public')->delete($teamMember->getOriginal('image'));
            Log::info('Deleted old team member image: ' . $teamMember->getOriginal('image'));
        }
    }

    /**
     * Handle the AboutTeamMember "deleted" event.
     */
    public function deleted(AboutTeamMember $teamMember): void
    {
        if ($teamMember->image) {
            Storage::disk('public')->delete($teamMember->image);
            Log::info('Deleted team member image on record deletion: ' . $teamMember->image);
        }
    }
}