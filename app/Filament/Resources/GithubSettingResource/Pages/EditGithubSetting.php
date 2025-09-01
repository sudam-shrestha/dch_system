<?php

namespace App\Filament\Resources\GithubSettingResource\Pages;

use App\Filament\Resources\GithubSettingResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditGithubSetting extends EditRecord
{
    protected static string $resource = GithubSettingResource::class;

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
            ->title('Github Setting updated successfully');
    }
}
