<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CashFlowRowResource\Pages;
use App\Models\CashFlowRow;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CashFlowRowResource extends Resource
{
    protected static ?string $model = CashFlowRow::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $navigationLabel = 'Flow';

    protected static ?string $modelLabel = 'Income Expense Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Select::make('kind')->label('Kind')->options(['income' => 'Income', 'expense' => 'Expense'])->required(),
                Forms\Components\TextInput::make('label')->label('Label')->required()->maxLength(180),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\TextInput::make('source')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kind')->label('Kind')->badge()->searchable(),
                Tables\Columns\TextColumn::make('label')->label('Label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->searchable()->sortable(),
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
