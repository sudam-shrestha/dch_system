<?php

namespace App\Filament\Resources\PassengerResource\Pages;

use App\Filament\Resources\PassengerResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreatePassenger extends CreateRecord
{
    protected static string $resource = PassengerResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
        protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Passenger created successfully');
    }

}
