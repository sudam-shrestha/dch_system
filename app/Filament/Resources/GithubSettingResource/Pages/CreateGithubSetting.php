<?php

namespace App\Filament\Resources\GithubSettingResource\Pages;

use App\Filament\Resources\GithubSettingResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateGithubSetting extends CreateRecord
{
    protected static string $resource = GithubSettingResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
        protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Github Setting created successfully');
    }
}
