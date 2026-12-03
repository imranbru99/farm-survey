<?php

namespace App\Filament\Books;

use App\Filament\Books\FarmSurveySupplyResource\Pages;
use App\Models\FarmSurveySupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FarmSurveySupplyResource extends Resource
{
    protected static ?string $model = FarmSurveySupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Farm Survey';

    protected static ?string $modelLabel = 'Suppliers · Farm Survey';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('supplier_name')->label('Supplier')->required()->maxLength(180),
                Forms\Components\TextInput::make('sku_code')->label('Supplier SKU')->required()->maxLength(180),
                Forms\Components\DatePicker::make('next_delivery')->label('Next delivery'),
                Forms\Components\Toggle::make('preferred')->label('Preferred'),
                Forms\Components\TextInput::make('contact_name')->label('Supplier contact')->required()->maxLength(180),
                Forms\Components\TextInput::make('warehouse_name')->label('Ships from')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier_name')->label('Supplier')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sku_code')->label('Supplier SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_delivery')->label('Next delivery')->date()->sortable(),
                Tables\Columns\IconColumn::make('preferred')->label('Preferred')->boolean(),
                Tables\Columns\TextColumn::make('contact_name')->label('Supplier contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('warehouse_name')->label('Ships from')->searchable()->sortable(),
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
