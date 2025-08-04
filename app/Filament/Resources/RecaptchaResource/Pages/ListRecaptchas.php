<?php

namespace App\Filament\Resources\RecaptchaResource\Pages;

use App\Filament\Resources\RecaptchaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecaptchas extends ListRecords
{
    protected static string $resource = RecaptchaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
