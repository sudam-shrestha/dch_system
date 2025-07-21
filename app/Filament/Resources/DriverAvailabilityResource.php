<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverAvailabilityResource\Pages;
use App\Filament\Resources\DriverAvailabilityResource\RelationManagers;
use App\Models\DriverAvailability;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverAvailabilityResource extends Resource
{
    protected static ?string $model = DriverAvailability::class;
    protected static ?string $navigationGroup = 'Driver Management';
    protected static ?string $navigationIcon = 'heroicon-o-clock';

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
            ->schema([
                Section::make('Driver Availability Details')
                    ->columns(1)
                    ->schema(self::getDriverAvailabilityFormSchema())
            ]);
    }
    public static function getDriverAvailabilityFormSchema(): array
    {
        return [
                Forms\Components\Select::make('driver_id')
                ->required()
                ->relationship('driver', 'name')
                ->searchable()
                ->preload()
                ->createOptionForm(DriverResource::getDriverFormSchema()),
            Forms\Components\Textarea::make('remarks')
                ->columnSpanFull(),
            Forms\Components\Toggle::make('availability')
                ->required()
                ->default(true),

        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('driver.name')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user'),
                Tables\Columns\ToggleColumn::make('availability')
                    ->sortable()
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
                TernaryFilter::make('availability')
                    ->label('Availability')
                    ->boolean()
                    ->trueLabel('Available')
                    ->falseLabel('Unavailable'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Vehicle deleted successfully'),
                    ),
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
            'index' => Pages\ListDriverAvailabilities::route('/'),
            'create' => Pages\CreateDriverAvailability::route('/create'),
            'edit' => Pages\EditDriverAvailability::route('/{record}/edit'),
        ];
    }
}
