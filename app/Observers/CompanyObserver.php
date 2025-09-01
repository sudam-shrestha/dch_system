<?php

namespace App\Observers;

use App\Models\Company;
use Illuminate\Support\Facades\Storage;

class CompanyObserver
{
    /**
     * Handle the Company "created" event.
     */
    public function created(Company $company): void
    {
        //
    }

    /**
     * Handle the Company "updated" event.
     */
 public function updated(Company $company): void
    {
        
        $originalLogo = $company->getOriginal('logo');

       
        if ($originalLogo && $originalLogo !== $company->logo) {
        
            Storage::disk('public')->delete($originalLogo);
        }
    }

    /**
     * Handle the Company "deleted" event.
     */
    public function deleted(Company $company): void
    {
        // This is the corrected logic for a single file upload.

        // 1. Check if the 'logo' property is not empty.
        if (!empty($company->logo)) {
            // 2. Delete the single file from the 'public' disk.
            //    No 'foreach' loop is needed.
            Storage::disk('public')->delete($company->logo);
        }
    }


    /**
     * Handle the Company "restored" event.
     */
    public function restored(Company $company): void
    {
        //
    }

    /**
     * Handle the Company "force deleted" event.
     */
    public function forceDeleted(Company $company): void
    {
        //
    }
}
