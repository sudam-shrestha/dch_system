<?php

namespace App\Observers;

use App\Models\CarBooking;

class BookingObserver
{
    /**
     * Handle the CarBooking "created" event.
     */
    public function created(CarBooking $carBooking): void
    {
        $carBooking->passenger()->update(['status'=> 'booked']);
    }

    /**
     * Handle the CarBooking "updated" event.
     */
    public function updated(CarBooking $carBooking): void
    {
        //
    }

    /**
     * Handle the CarBooking "deleted" event.
     */
    public function deleted(CarBooking $carBooking): void
    {
        //
    }

    /**
     * Handle the CarBooking "restored" event.
     */
    public function restored(CarBooking $carBooking): void
    {
        //
    }

    /**
     * Handle the CarBooking "force deleted" event.
     */
    public function forceDeleted(CarBooking $carBooking): void
    {
        //
    }
}
