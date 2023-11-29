<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HelpdeskQuestionResource\Pages;
use App\Filament\Resources\HelpdeskQuestionResource\RelationManagers;
use App\Models\HelpdeskQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HelpdeskQuestionResource extends Resource
{
    protected static ?string $model = HelpdeskQuestion::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('category_id')
                    ->label('Catégorie')
                    ->relationship('category', 'name')
                    ->required(),
                Forms\Components\TextInput::make('title')->label('Titre')
                    ->required()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('answer')->label('Contenu')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('order')->label('Ordre')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('status')->label('Statut')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category.name')->label('Catégorie')->searchable(),
                Tables\Columns\TextColumn::make('title')->label('Titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('views')->label('Vues')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('order')->label('Ordre')
                    ->numeric()
                    ->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('status')->label('Statut')
                    ->boolean(),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()->toggleable(isToggledHiddenByDefault: true),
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
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListHelpdeskQuestions::route('/'),
            'create' => Pages\CreateHelpdeskQuestion::route('/create'),
            'view' => Pages\ViewHelpdeskQuestion::route('/{record}'),
            'edit' => Pages\EditHelpdeskQuestion::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
