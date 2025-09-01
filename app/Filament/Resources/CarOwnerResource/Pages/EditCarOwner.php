<?php

namespace App\Filament\Resources\CarOwnerResource\Pages;

use App\Filament\Resources\CarOwnerResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditCarOwner extends EditRecord
{
    protected static string $resource = CarOwnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Car Owner updated successfully');
    }
}
