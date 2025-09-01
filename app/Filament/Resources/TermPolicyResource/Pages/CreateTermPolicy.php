<?php

namespace App\Filament\Resources\TermPolicyResource\Pages;

use App\Filament\Resources\TermPolicyResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateTermPolicy extends CreateRecord
{
    protected static string $resource = TermPolicyResource::class;

        protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Term Policy created successfully');
    }
}
