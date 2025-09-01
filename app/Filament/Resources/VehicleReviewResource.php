<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleReviewResource\Pages;
use App\Filament\Resources\VehicleReviewResource\RelationManagers;
use App\Models\VehicleReview;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehicleReviewResource extends Resource
{
    protected static ?string $model = VehicleReview::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
        protected static ?string $navigationGroup = 'Settings';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
  
    public static function form(Form $form): Form
    {
        return $form
            ->schema(self::getVehicleReviewFormSchema());
    }
    public static function getVehicleReviewFormSchema(): array
    {
        return [
                Section::make('Vehicle Review Details')
                    ->columns(2)
                    ->schema([
                    Forms\Components\Select::make('vehicle_id')
                    ->relationship('vehicle', 'name')
                    ->searchable()
                    ->preload()
                    ->default(null),
                Forms\Components\Select::make('passenger_id')
                    ->relationship('passenger', 'name')
                    ->searchable()
                    ->preload()
                    ->default(null),
                Forms\Components\Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('rating')
                    ->required()
                    ->numeric(),
                Forms\Components\Toggle::make('status')
                    ->required(),
                    ])
                    ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('vehicle.name')
                   
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-truck'),
                Tables\Columns\TextColumn::make('passenger.name')
                    
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-user'),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-star'),
                Tables\Columns\ToggleColumn::make('status')
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('primary')
                    ->offColor('gray'),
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
            'index' => Pages\ListVehicleReviews::route('/'),
            'create' => Pages\CreateVehicleReview::route('/create'),
            'edit' => Pages\EditVehicleReview::route('/{record}/edit'),
        ];
    }
}
