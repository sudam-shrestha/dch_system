<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverReviewResource\Pages;
use App\Filament\Resources\DriverReviewResource\RelationManagers;
use App\Models\DriverReview;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverReviewResource extends Resource
{
    protected static ?string $model = DriverReview::class;

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Driver Review Details')
                    ->columns(2)
                    ->schema(self::getDriverReviewFormSchema()),
            ]);
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
    public static function getDriverReviewFormSchema(): array
    {
        return [
            Forms\Components\Select::make('driver_id')
                ->relationship('driver', 'name')
                ->label('Driver')
             
                ->searchable()
                ->preload()
                ->required()
                    ->default(null),
                Forms\Components\Select::make('passenger_id')
                    ->relationship('passenger', 'name')
                    ->label('Passenger')
                    
                    ->required()
                    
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
                ->label('Status')
                ->onIcon('heroicon-o-check-circle')
                ->offIcon('heroicon-o-x-circle')
                ->onColor('primary')
                ->default(true)
                ->required(),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('driver.name')
                    ->numeric()
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-user'),
                Tables\Columns\TextColumn::make('passenger.name')
                    ->numeric()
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
            'index' => Pages\ListDriverReviews::route('/'),
            'create' => Pages\CreateDriverReview::route('/create'),
            'edit' => Pages\EditDriverReview::route('/{record}/edit'),
        ];
    }
}
