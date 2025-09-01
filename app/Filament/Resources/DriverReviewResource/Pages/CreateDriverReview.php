<?php

namespace App\Filament\Resources\DriverReviewResource\Pages;

use App\Filament\Resources\DriverReviewResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateDriverReview extends CreateRecord
{
    protected static string $resource = DriverReviewResource::class;
     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
        protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Driver Review created successfully');
    }
}
