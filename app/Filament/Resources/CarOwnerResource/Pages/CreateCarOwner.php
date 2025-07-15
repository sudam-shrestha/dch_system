<?php

namespace App\Filament\Resources\CarOwnerResource\Pages;

use App\Filament\Resources\CarOwnerResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateCarOwner extends CreateRecord
{
    protected static string $resource = CarOwnerResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Car Owner created successfully');
    }

}
