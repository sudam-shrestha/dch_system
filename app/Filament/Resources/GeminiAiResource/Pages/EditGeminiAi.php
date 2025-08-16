<?php

namespace App\Filament\Resources\GeminiAiResource\Pages;

use App\Filament\Resources\GeminiAiResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditGeminiAi extends EditRecord
{
    protected static string $resource = GeminiAiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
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
            ->title('Gemini Ai configuration updated successfully');
    }
}
