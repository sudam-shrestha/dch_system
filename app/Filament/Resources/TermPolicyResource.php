<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TermPolicyResource\Pages;
use App\Filament\Resources\TermPolicyResource\RelationManagers;
use App\Models\TermPolicy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TermPolicyResource extends Resource
{
    protected static ?string $model = TermPolicy::class;
    
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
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
                Forms\Components\RichEditor::make('privacy_policy')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('cookies_policy')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('terms_and_conditions')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('privacy_policy')
                    ->label('Privacy Policy')
                    ->limit(50)
                    ->wrap()
                    ->html(),
                Tables\Columns\TextColumn::make('cookies_policy')
                    ->label('Cookies Policy')
                    ->limit(50)
                    ->wrap()
                    ->html(),
                Tables\Columns\TextColumn::make('terms_and_conditions')
                    ->label('terms and conditions')
                    ->limit(50)
                    ->wrap()
                    ->html(),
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
            'index' => Pages\ListTermPolicies::route('/'),
            'create' => Pages\CreateTermPolicy::route('/create'),
            'edit' => Pages\EditTermPolicy::route('/{record}/edit'),
        ];
    }
}
