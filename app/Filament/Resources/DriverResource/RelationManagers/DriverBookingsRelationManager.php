<?php

namespace App\Filament\Resources\DriverResource\RelationManagers;

use App\Filament\Resources\DriverBookingResource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverBookingsRelationManager extends RelationManager
{
    protected static string $relationship = 'driver_bookings';

    protected static ?string $title = 'Driver Bookings';

    public function form(Form $form): Form
    {
        return $form
            ->schema(DriverBookingResource::getDriverBookingFormSchema());
    }

    public function table(Table $table): Table
    {
        return $table
    ->recordTitleAttribute('name')
    ->columns([
        Tables\Columns\TextColumn::make('passenger.name')
            ->searchable()
            ->sortable()
            ->icon('heroicon-o-user'),
        Tables\Columns\TextColumn::make('date')
            ->date()
            ->sortable()
            ->icon('heroicon-o-calendar'),
        Tables\Columns\TextColumn::make('departure_time')
            ->icon('heroicon-o-clock'),
        Tables\Columns\TextColumn::make('finish_time')
            ->icon('heroicon-o-stop'),
        Tables\Columns\TextColumn::make('from')
            ->searchable(),
        Tables\Columns\TextColumn::make('to')
            ->searchable(),
        Tables\Columns\TextColumn::make('payment_type')
            ->searchable()
            ->icon('heroicon-o-credit-card'),
        Tables\Columns\TextColumn::make('booking_type')
            ->searchable()
            ->sortable()
            ->badge()
            ->icon(fn(string $state): string => match ($state) {
                'round_trip' => 'heroicon-o-check-circle',
                'one_way' => 'heroicon-o-clock',
                default => 'heroicon-o-question-mark-circle',
            })
            ->color(fn(string $state): string => match ($state) {
                'round_trip' => 'success',
                'one_way' => 'warning',
                default => 'gray',
            })
            ->formatStateUsing(fn(string $state): string => match ($state) {
                'round_trip' => 'Round Trip',
                'one_way' => 'One Way',
                default => ucfirst(str_replace('_', ' ', $state)),
            }),
        Tables\Columns\TextColumn::make('amount')
            ->numeric()
            ->sortable()
            ->icon('heroicon-o-currency-dollar'),
        Tables\Columns\TextColumn::make('status')
            ->badge()
            ->icon(fn(string $state): string => match ($state) {
                'booked' => 'heroicon-o-check-circle',
                'rejected' => 'heroicon-o-x-circle',
                'pending' => 'heroicon-o-clock',
                default => 'heroicon-o-question-mark-circle',
            })
            ->color(fn(string $state): string => match ($state) {
                'booked' => 'success',
                'rejected' => 'danger',
                'pending' => 'warning',
                default => 'gray',
            })
            ->formatStateUsing(fn(string $state): string => match ($state) {
                'booked' => 'Booked',
                'rejected' => 'Rejected',
                'pending' => 'Pending',
                default => ucfirst(str_replace('_', ' ', $state)),
            })
            ->searchable(),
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
