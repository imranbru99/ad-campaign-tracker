<?php

namespace App\Filament\Books;

use App\Filament\Books\AdCampaignTrackerCrewResource\Pages;
use App\Models\AdCampaignTrackerCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AdCampaignTrackerCrewResource extends Resource
{
    protected static ?string $model = AdCampaignTrackerCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Santiago';

    protected static ?string $modelLabel = 'Crew · Santiago';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('role_title')->label('Role title')->required()->maxLength(180),
                Forms\Components\Select::make('shift_name')->label('Shift')->options(['open' => 'Open', 'mid' => 'Mid', 'close' => 'Close', 'night' => 'Night'])->required(),
                Forms\Components\TextInput::make('hours_week')->label('Hours this week')->numeric(),
                Forms\Components\Toggle::make('active_crew')->label('Active'),
                Forms\Components\TextInput::make('skill_name')->label('Skill')->required()->maxLength(180),
                Forms\Components\TextInput::make('language_name')->label('Language')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('role_title')->label('Role title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shift_name')->label('Shift')->badge()->searchable(),
                Tables\Columns\TextColumn::make('hours_week')->label('Hours this week')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('active_crew')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('skill_name')->label('Skill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('language_name')->label('Language')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
