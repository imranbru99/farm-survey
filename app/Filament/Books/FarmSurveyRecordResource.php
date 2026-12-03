<?php

namespace App\Filament\Books;

use App\Filament\Books\FarmSurveyRecordResource\Pages;
use App\Models\FarmSurveyRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FarmSurveyRecordResource extends Resource
{
    protected static ?string $model = FarmSurveyRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Farm Survey';

    protected static ?string $modelLabel = 'Farm Survey';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('field_code')->label('Field')->required()->maxLength(180),
                Forms\Components\TextInput::make('crop_name')->label('Crop or herd')->required()->maxLength(180),
                Forms\Components\Textarea::make('field_note')->label('Field note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('field_code')->label('Field')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('crop_name')->label('Crop or herd')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('field_note')->label('Field note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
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
