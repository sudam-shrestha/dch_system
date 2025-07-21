<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyResource\Pages;
use App\Filament\Resources\CompanyResource\RelationManagers;
use App\Models\Company;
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
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationGroup = 'Company Management';
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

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
        return $form->schema(self::getFormSchema());
    }
    private static function getFormSchema(): array
    {
        return [
            Section::make('Company Details')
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
                    Forms\Components\TextInput::make('tel')
                        ->tel()
                        ->maxLength(255)
                        ->default(null),
                    Forms\Components\TextInput::make('pan')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\FileUpload::make('logo')
                        ->required()
                        ->directory('companies')
                        ->image()
                        ->maxSize(1024)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('facebook')
                        ->maxLength(255)
                        ->default(null),
                    Forms\Components\TextInput::make('instagram')
                        ->maxLength(255)
                        ->default(null),
                    Forms\Components\TextInput::make('youtube')
                        ->maxLength(255)
                        ->default(null),
                    Forms\Components\TextInput::make('twitter')
                        ->maxLength(255)
                        ->default(null),
                    Forms\Components\TextInput::make('playstore')
                        ->maxLength(255)
                        ->default(null),
                    Forms\Components\TextInput::make('appstore')
                        ->maxLength(255)
                        ->default(null),
                ])
        ];
    }



    public static function table(Table $table): Table
    {return $table
       ->columns([
        Tables\Columns\ImageColumn::make('logo')
            ->width(100)
            ->height(100)
            ->extraAttributes(['class' => 'ronded-lg']),
        Tables\Columns\TextColumn::make('name')
            ->searchable()
            ->icon('heroicon-o-user'),
        Tables\Columns\TextColumn::make('email')
            ->searchable()
            ->icon('heroicon-o-envelope'),
        Tables\Columns\TextColumn::make('phone')
            ->searchable()
            ->icon('heroicon-o-device-phone-mobile'),
        Tables\Columns\TextColumn::make('tel')
            ->searchable()
            ->icon('heroicon-o-phone'),
        Tables\Columns\TextColumn::make('pan')
            ->searchable()
            ->icon('heroicon-o-document-text'),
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
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from'),
                        DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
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
                            ->title('Company deleted successfully'),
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
            'index' => Pages\ListCompanies::route('/'),
        ];
    }
}
