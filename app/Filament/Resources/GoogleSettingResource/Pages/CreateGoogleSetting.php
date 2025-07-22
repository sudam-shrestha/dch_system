<?php

namespace App\Filament\Resources\GoogleSettingResource\Pages;

use App\Filament\Resources\GoogleSettingResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateGoogleSetting extends CreateRecord
{
    protected static string $resource = GoogleSettingResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
        protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Google Setting created successfully');
    }
}
