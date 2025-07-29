<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MailSettingResource\Pages;
use App\Filament\Resources\MailSettingResource\RelationManagers;
use App\Models\MailSetting;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MailSettingResource extends Resource
{
    protected static ?string $model = MailSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Media Management';

    protected static ?string $navigationLabel = 'Mail Configuration';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
    public static function canCreate(): bool
    {
        return static::getModel()::count() < 1;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               Section::make('Mail Details')
                ->columns(2)
                ->schema(self::getMailFormSchema())
            ]);
    }
    public static function getMailFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('mail_mailer')
                ->required(),
            Forms\Components\TextInput::make('mail_host')
                ->required(),
            Forms\Components\TextInput::make('mail_port')
                ->required(),
            Forms\Components\TextInput::make('mail_username')
                ->required(),
            Forms\Components\TextInput::make('mail_encryption')
                ->required(),
            Forms\Components\TextInput::make('mail_password')
                ->required()
                ->password()
                 ->revealable(),
            
            Forms\Components\TextInput::make('mail_from_address')
                ->required(),
            Forms\Components\TextInput::make('mail_from_name')
                ->required(),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mail_mailer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mail_host')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mail_port')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mail_username')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mail_encryption')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mail_from_address')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mail_from_name')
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
            'index' => Pages\ListMailSettings::route('/'),
            'create' => Pages\CreateMailSetting::route('/create'),
            'edit' => Pages\EditMailSetting::route('/{record}/edit'),
        ];
    }
}
