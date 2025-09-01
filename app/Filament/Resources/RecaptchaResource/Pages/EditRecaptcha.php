<?php

namespace App\Filament\Resources\RecaptchaResource\Pages;

use App\Filament\Resources\RecaptchaResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditRecaptcha extends EditRecord
{
    protected static string $resource = RecaptchaResource::class;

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
            ->title('Recaptcha Setting updated successfully');
    }
}
