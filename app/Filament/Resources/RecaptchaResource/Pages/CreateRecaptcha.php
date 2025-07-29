<?php

namespace App\Filament\Resources\RecaptchaResource\Pages;

use App\Filament\Resources\RecaptchaResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateRecaptcha extends CreateRecord
{
    protected static string $resource = RecaptchaResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Recaptcha settings created successfully');
    }
}
