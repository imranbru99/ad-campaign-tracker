<?php

namespace App\Filament\Books;

use App\Filament\Books\AdCampaignTrackerDiaryResource\Pages;
use App\Models\AdCampaignTrackerDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AdCampaignTrackerDiaryResource extends Resource
{
    protected static ?string $model = AdCampaignTrackerDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Brightfield';

    protected static ?string $modelLabel = 'Diary · Brightfield';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
                Forms\Components\Toggle::make('closed_flag')->label('Closed'),
                Forms\Components\TextInput::make('witness_name')->label('Witness')->required()->maxLength(180),
                Forms\Components\TextInput::make('next_step')->label('Next step')->required()->maxLength(180),
                Forms\Components\DatePicker::make('happened_on')->label('Happened'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('closed_flag')->label('Closed')->boolean(),
                Tables\Columns\TextColumn::make('witness_name')->label('Witness')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_step')->label('Next step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_on')->label('Happened')->date()->sortable(),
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
