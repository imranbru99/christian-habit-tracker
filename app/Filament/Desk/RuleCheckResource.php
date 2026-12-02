<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RuleCheckResource\Pages;
use App\Models\RuleCheck;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RuleCheckResource extends Resource
{
    protected static ?string $model = RuleCheck::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    protected static ?string $navigationLabel = 'Rule';

    protected static ?string $modelLabel = 'Christian Habit Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('rule_name')->label('Rule')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Day'),
                Forms\Components\Toggle::make('kept')->label('Kept'),
                Forms\Components\TextInput::make('slip')->label('Slip')->required()->maxLength(180),
                Forms\Components\TextInput::make('streak')->label('Streak')->numeric(),
                Forms\Components\Select::make('sphere')->label('Sphere')->options(['prayer' => 'Prayer', 'scripture' => 'Scripture', 'fasting' => 'Fasting', 'alms' => 'Alms', 'speech' => 'Speech'])->required(),
                Forms\Components\Textarea::make('examen')->label('Examen')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('rule_name')->label('Rule')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Day')->date()->sortable(),
                Tables\Columns\IconColumn::make('kept')->label('Kept')->boolean(),
                Tables\Columns\TextColumn::make('slip')->label('Slip')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('streak')->label('Streak')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sphere')->label('Sphere')->badge()->searchable(),
                Tables\Columns\TextColumn::make('examen')->label('Examen')->limit(40)->toggleable(),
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
