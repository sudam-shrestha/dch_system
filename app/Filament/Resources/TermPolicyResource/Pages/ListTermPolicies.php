<?php

namespace App\Filament\Resources\TermPolicyResource\Pages;

use App\Filament\Resources\TermPolicyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTermPolicies extends ListRecords
{
    protected static string $resource = TermPolicyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
