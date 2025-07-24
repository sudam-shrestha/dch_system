<?php

namespace App\Filament\Resources\GithubSettingResource\Pages;

use App\Filament\Resources\GithubSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGithubSettings extends ListRecords
{
    protected static string $resource = GithubSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
