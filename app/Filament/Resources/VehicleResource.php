<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Filament\Resources\VehicleResource\RelationManagers;
use App\Models\Vehicle;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               Section::make('Vehicle Details')
               ->columns(2)
               ->schema([
                  
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('short_description')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\Select::make('car_owner_id')
                    ->relationship('carOwner', 'name')
                     ->preload()
                    ->searchable()
                    ->createOptionForm([
                   Section::make('Car Owner Details')
                   ->columns(2)
                   ->schema([
                         Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('address')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('status')
                    ->required()
                    
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ,
                Forms\Components\TextInput::make('amount')
                    ->required()
                    ->maxLength(255)
                    ->default(0),
                   ])
                    ])
                    ->default(null),
                Forms\Components\Select::make('vehicle_type_id')
                    ->relationship('vehicleType', 'name')
                    ->preload()
                    ->searchable()
                    ->createOptionForm([
                    Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                    ])
                    ->default(null),
                Forms\Components\RichEditor::make('description')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('seat')
                    ->required()
                    ->numeric()
                   ,
                Forms\Components\TextInput::make('transmission')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('pictures')
                    ->required()
                    ->multiple()
                  
                    ->reorderable()
                    ->directory('vehicles-pictures')
                    ->columnSpanFull(),
               ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('pictures.0')
                ->width(100)
                ->height(100),
                Tables\Columns\TextColumn::make('carOwner.name')
                    
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('short_description')
                    ->searchable(),
                Tables\Columns\TextColumn::make('seat')
                    ->searchable(),
                Tables\Columns\TextColumn::make('transmission')
                    ->searchable(),
                    Tables\Columns\TextColumn::make('vehicleType.name')
                    
                    ->sortable(),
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
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}
