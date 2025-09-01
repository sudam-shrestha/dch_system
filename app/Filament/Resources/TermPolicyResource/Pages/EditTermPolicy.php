<?php

namespace App\Filament\Resources\TermPolicyResource\Pages;

use App\Filament\Resources\TermPolicyResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditTermPolicy extends EditRecord
{
    protected static string $resource = TermPolicyResource::class;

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
            ->title('Terms and Policy updated successfully');
    }
}
