<?php

namespace App\Filament\Resources\DriverReviewResource\Pages;

use App\Filament\Resources\DriverReviewResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditDriverReview extends EditRecord
{
    protected static string $resource = DriverReviewResource::class;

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
            ->title('Driver Review updated successfully');
    }
}
