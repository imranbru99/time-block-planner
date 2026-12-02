<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TimeBlockResource\Pages;
use App\Models\TimeBlock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TimeBlockResource extends Resource
{
    protected static ?string $model = TimeBlock::class;

    protected static ?string $navigationIcon = 'heroicon-o-square-2-stack';

    protected static ?string $navigationLabel = 'Blocks';

    protected static ?string $modelLabel = 'Time Block Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('start_hm')->label('Start')->required()->maxLength(180),
                Forms\Components\TextInput::make('end_hm')->label('End')->required()->maxLength(180),
                Forms\Components\TextInput::make('job')->label('Job')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('start_hm')->label('Start')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('end_hm')->label('End')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('job')->label('Job')->searchable()->sortable(),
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
