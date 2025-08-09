<?php

namespace App\Filament\Resources\GeminiAiResource\Pages;

use App\Filament\Resources\GeminiAiResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateGeminiAi extends CreateRecord
{
    protected static string $resource = GeminiAiResource::class;
     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
        protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Gemini Ai configuration created successfully');
    }
}
