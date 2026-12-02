<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RecoveryDayResource\Pages;
use App\Models\RecoveryDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecoveryDayResource extends Resource
{
    protected static ?string $model = RecoveryDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    protected static ?string $navigationLabel = 'Recovery';

    protected static ?string $modelLabel = 'Recovery Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\Select::make('soreness')->label('Soreness')->options(['low' => 'Low', 'mid' => 'Mid', 'high' => 'High'])->required(),
                Forms\Components\Toggle::make('slept')->label('Slept'),
                Forms\Components\Toggle::make('train')->label('Train today'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('soreness')->label('Soreness')->badge()->searchable(),
                Tables\Columns\IconColumn::make('slept')->label('Slept')->boolean(),
                Tables\Columns\IconColumn::make('train')->label('Train today')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
