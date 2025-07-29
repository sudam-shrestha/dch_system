<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutTeamMemberResource\Pages;
use App\Filament\Resources\AboutTeamMemberResource\RelationManagers;
use App\Models\AboutTeamMember;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AboutTeamMemberResource extends Resource
{
    protected static ?string $model = AboutTeamMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
     protected static ?string $navigationGroup = 'Page Management';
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
                Section::make('About Team Member Details')
                    ->columns(2)
                    ->schema(self::getAboutTeamMemberFormSchema())


            ]);
    }
    public static function getAboutTeamMemberFormSchema()
    {
        return [
            // Forms\Components\TextInput::make('about_page_id')
            //         ->numeric()
            //         ->default(null),
            Forms\Components\TextInput::make('name')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('position')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('team-member-images')
                    ->columnSpanFull(),
                
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('about_page_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('position')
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
            'index' => Pages\ListAboutTeamMembers::route('/'),
            'create' => Pages\CreateAboutTeamMember::route('/create'),
            'edit' => Pages\EditAboutTeamMember::route('/{record}/edit'),
        ];
    }
}
