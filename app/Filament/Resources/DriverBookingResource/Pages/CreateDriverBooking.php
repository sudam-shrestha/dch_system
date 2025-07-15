<?php

namespace App\Filament\Resources\DriverBookingResource\Pages;

use App\Filament\Resources\DriverBookingResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateDriverBooking extends CreateRecord
{
    protected static string $resource = DriverBookingResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Driver Booking created successfully');
    }

}
