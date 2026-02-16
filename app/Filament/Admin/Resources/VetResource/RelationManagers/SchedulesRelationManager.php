<?php

namespace App\Filament\Admin\Resources\VetResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SchedulesRelationManager extends RelationManager
{
    protected static string $relationship = 'vetSchedules';

    protected static ?string $title = 'Weekly Schedule';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('day_of_week')
                    ->options([
                        0 => 'Sunday',
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                    ])
                    ->required(),

                Forms\Components\Toggle::make('is_working')
                    ->label('Working Day')
                    ->default(true),

                Forms\Components\TimePicker::make('start_time')
                    ->required()
                    ->visible(fn ($get) => $get('is_working')),

                Forms\Components\TimePicker::make('end_time')
                    ->required()
                    ->after('start_time')
                    ->visible(fn ($get) => $get('is_working')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('day_of_week')
            ->columns([
                Tables\Columns\TextColumn::make('day_name')
                    ->label('Day')
                    ->sortable(query: fn ($query, $direction) => $query->orderBy('day_of_week', $direction)),

                Tables\Columns\IconColumn::make('is_working')
                    ->boolean()
                    ->label('Working'),

                Tables\Columns\TextColumn::make('start_time')
                    ->time('H:i'),

                Tables\Columns\TextColumn::make('end_time')
                    ->time('H:i'),
            ])
            ->defaultSort('day_of_week')
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
