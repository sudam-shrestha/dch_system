<?php

namespace App\Filament\Resources\GoogleSettingResource\Pages;

use App\Filament\Resources\GoogleSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGoogleSettings extends ListRecords
{
    protected static string $resource = GoogleSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
