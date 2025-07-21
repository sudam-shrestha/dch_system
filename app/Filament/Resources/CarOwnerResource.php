<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarOwnerResource\Pages;
use App\Filament\Resources\CarOwnerResource\RelationManagers;
use App\Filament\Resources\CarOwnerResource\RelationManagers\CarBookingsRelationManager;
use App\Models\CarOwner;    
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CarOwnerResource extends Resource
{
    protected static ?string $model = CarOwner::class;
    protected static ?string $navigationGroup = 'User Management';

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $recordTitleAttribute = 'name';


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
                Section::make('Driver Details')
                    ->columns(2)
                    ->schema(self::getCarOwnerFormSchema())
            ]);
               
    }

    public static function getCarOwnerFormSchema(): array
    {
        return [
          
              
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
                        ]),
                    Forms\Components\TextInput::make('amount')
                        ->required()
                        ->numeric()
                        ->prefix('Rs')
                        ->default(0),
               
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
           
    ->columns([
        Tables\Columns\TextColumn::make('name')
            ->searchable()
            ->icon('heroicon-o-user')
            ->color('green'),
        Tables\Columns\TextColumn::make('email')
            ->searchable()
            ->icon('heroicon-o-envelope') 
            ->color('purple'),
        Tables\Columns\TextColumn::make('phone')
            ->searchable()
            ->icon('heroicon-o-phone')
            ->color('teal'),
        Tables\Columns\TextColumn::make('address')
            ->searchable()
            ->icon('heroicon-o-map')
            ->color('gray'),
        Tables\Columns\TextColumn::make('status')
            ->badge()
            ->icon(fn(string $state): string => match ($state) {
                'active' => 'heroicon-o-check-circle',
                'inactive' => 'heroicon-o-x-circle',
                default => 'heroicon-o-question-mark-circle',
            })
            ->color(fn(string $state): string => match ($state) {
                'active' => 'success',
                'inactive' => 'danger',
                default => 'gray',
            })
            ->formatStateUsing(fn(string $state): string => match ($state) {
                'active' => 'Active',
                'inactive' => 'Inactive',
                default => ucfirst(str_replace('_', ' ', $state)),
            })
            ->searchable(),
        Tables\Columns\TextColumn::make('amount')
            ->money('npr')
            ->sortable()
            ->searchable()
            ->icon('heroicon-o-currency-rupee'),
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
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from'),
                        DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                ])
              
            ->actions([
                Tables\Actions\ViewAction::make(),
                    
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Car Owner deleted successfully'),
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
            CarBookingsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCarOwners::route('/'),
            'create' => Pages\CreateCarOwner::route('/create'),
            'edit' => Pages\EditCarOwner::route('/{record}/edit'),
        ];
    }
}