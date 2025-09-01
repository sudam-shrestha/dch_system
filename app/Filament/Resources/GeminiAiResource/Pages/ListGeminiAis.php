<?php

namespace App\Filament\Resources\GeminiAiResource\Pages;

use App\Filament\Resources\GeminiAiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGeminiAis extends ListRecords
{
    protected static string $resource = GeminiAiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
