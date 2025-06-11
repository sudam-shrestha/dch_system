<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarBookingResource\Pages;
use App\Filament\Resources\CarBookingResource\RelationManagers;
use App\Models\CarBooking;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CarBookingResource extends Resource
{
    protected static ?string $model = CarBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Vehicle & Passenger Details')

                    ->schema([
                        Forms\Components\Select::make('passenger_id')
                            ->relationship('passenger', 'name')
                            ->required(),
                        Forms\Components\Select::make('car_owner_id')
                            ->relationship('car_owner', 'name')
                            ->required(),

                        Forms\Components\Select::make('vehicle_type_id')
                            ->relationship('vehicle_type', 'name')
                            ->required(),
                        Forms\Components\TextInput::make('passenger_count')
                            ->required()
                            ->numeric(),
                        Forms\Components\TextInput::make('bag_luggage_count')
                            ->required()
                            ->numeric(),
                    ])
                    ->columns(2),

                Fieldset::make('Time and Location')
                    ->schema([
                        Forms\Components\TextInput::make('from')
                            ->label('Source')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('to')
                            ->label('Destination')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('date')
                            ->required(),
                        Forms\Components\DateTimePicker::make('departure_time')
                            ->withoutDate()
                            ->required(),
                        // ...

                    ])
                    ->columns(2),

                Forms\Components\TextInput::make('final_amount')
                    ->required()
                    ->numeric(),
                Forms\Components\Select::make('payment_type')
                    ->options([
                        'online' => 'online',
                        'cash' => 'cash'
                    ])
                    ->required(),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        'pending'=>'pending',
                        'booked'=>'booked',
                    ])
                    ->default('pending')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('passenger.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('car_owner.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('departure_time')
                ,
                Tables\Columns\TextColumn::make('from')
                    ->searchable(),
                Tables\Columns\TextColumn::make('to')
                    ->searchable(),
                Tables\Columns\TextColumn::make('estimated_amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('vehicle_type.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('passenger_count')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('bag_luggage_count')
                    ->numeric()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('final_amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCarBookings::route('/'),
            'create' => Pages\CreateCarBooking::route('/create'),
            'view' => Pages\ViewCarBooking::route('/{record}'),
            'edit' => Pages\EditCarBooking::route('/{record}/edit'),
        ];
    }
}
