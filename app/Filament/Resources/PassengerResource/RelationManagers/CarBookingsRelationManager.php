<?php

namespace App\Filament\Resources\PassengerResource\RelationManagers;

use App\Filament\Resources\CarBookingResource;
use App\Filament\Resources\PassengerResource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Mockery\Generator\StringManipulation\Pass\Pass;

class CarBookingsRelationManager extends RelationManager
{
    protected static string $relationship = 'car_bookings';
    protected static ?string $label = 'Booking';         // Singular label
    protected static ?string $pluralLabel = 'Bookings';  // ✅ This changes "Car Bookings" to "Bookings"
    protected static ?string $recordTitleAttribute = 'from';
    protected static ?string $title = 'Bookings';

    public function form(Form $form): Form
    {
        return $form
            ->schema(CarBookingResource::getCarBookingFormSchema());
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Vehicle Bookings')
            ->columns([
                Tables\Columns\TextColumn::make('date')->date()
                    ->icon('heroicon-o-calendar'),
                Tables\Columns\TextColumn::make('departure_time')->time()
                    ->icon('heroicon-o-clock'),
                Tables\Columns\TextColumn::make('from')
                    ->icon('heroicon-o-map-pin'),
                Tables\Columns\TextColumn::make('to')
                    ->icon('heroicon-o-flag'),
                Tables\Columns\TextColumn::make('passenger_count')->label('Passengers')
                    ->icon('heroicon-o-user-group'),
                Tables\Columns\TextColumn::make('bag_luggage_count')->label('Luggage')
                    ->icon('heroicon-o-briefcase'),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->icon(fn(string $state): string => match ($state) {
                        'pending' => 'heroicon-o-clock',
                        'booked' => 'heroicon-o-check-circle',
                        'rejected' => 'heroicon-o-x-circle',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'booked' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'booked' => 'Booked',
                        'rejected' => 'Rejected',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    }),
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
