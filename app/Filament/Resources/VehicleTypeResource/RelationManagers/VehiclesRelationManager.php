<?php

namespace App\Filament\Resources\VehicleTypeResource\RelationManagers;

use App\Filament\Resources\VehicleResource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehiclesRelationManager extends RelationManager
{
    protected static string $relationship = 'vehicles';

    public function form(Form $form): Form
    {
        return $form
            ->schema(VehicleResource::getVehicleFormSchema());
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Vehicles')

            ->columns([
                Tables\Columns\ImageColumn::make('pictures.0')
                    ->label('Picture')
                    ->width(100)
                    ->height(100)
                    ->extraAttributes(['class' => 'rounded-lg']),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->icon('heroicon-o-identification'),
                Tables\Columns\TextColumn::make('carOwner.name')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-user-group'),
                Tables\Columns\TextColumn::make('vehicleType.name')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-truck'),
                Tables\Columns\TextColumn::make('seat')
                    ->numeric()
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-clipboard-document-list'),
                Tables\Columns\TextColumn::make('transmission')
                    ->searchable()
                    ->badge()
                    ->icon(fn(string $state): string => match (strtolower($state)) {
                        'automatic' => 'heroicon-o-cog',
                        'manual' => 'heroicon-o-wrench',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match (strtolower($state)) {
                        'automatic' => 'success',
                        'manual' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match (strtolower($state)) {
                        'automatic' => 'Automatic',
                        'manual' => 'Manual',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->icon('heroicon-o-calendar'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->icon('heroicon-o-refresh'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
