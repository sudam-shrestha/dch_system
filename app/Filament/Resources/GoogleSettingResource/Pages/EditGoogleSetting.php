<?php

namespace App\Filament\Resources\GoogleSettingResource\Pages;

use App\Filament\Resources\GoogleSettingResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditGoogleSetting extends EditRecord
{
    protected static string $resource = GoogleSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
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
            ->title('Google Setting updated successfully');
    }
}
