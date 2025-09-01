<?php

namespace App\Filament\Resources\DriverResource\RelationManagers;

use App\Filament\Resources\DriverAvailabilityResource;
use App\Models\DriverAvailability;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverAvailabilitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'driver_availabilities';

    public function form(Form $form): Form
    {
        return $form
            ->schema(DriverAvailabilityResource::getDriverAvailabilityFormSchema());
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Driver Availabilities')
            ->columns([
                Tables\Columns\TextColumn::make('driver.name')
                ->icon('heroicon-o-user'),
                Tables\Columns\ToggleColumn::make('availability')
                    ->onIcon('heroicon-o-check-circle') 
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('primary') 
                    ->offColor('gray'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
               Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                  
                ]),
            ]);
    }
}
