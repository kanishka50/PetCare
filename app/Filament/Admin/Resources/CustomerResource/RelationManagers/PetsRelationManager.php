<?php

namespace App\Filament\Admin\Resources\CustomerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PetsRelationManager extends RelationManager
{
    protected static string $relationship = 'pets';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pet Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('species')
                            ->options([
                                'dog' => 'Dog',
                                'cat' => 'Cat',
                                'bird' => 'Bird',
                                'rabbit' => 'Rabbit',
                                'hamster' => 'Hamster',
                                'fish' => 'Fish',
                                'turtle' => 'Turtle',
                                'other' => 'Other',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('breed')
                            ->maxLength(255),

                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'unknown' => 'Unknown',
                            ])
                            ->native(false),

                        Forms\Components\DatePicker::make('date_of_birth')
                            ->maxDate(now()),

                        Forms\Components\TextInput::make('weight')
                            ->numeric()
                            ->suffix('kg')
                            ->step(0.01),

                        Forms\Components\TextInput::make('color')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('microchip_number')
                            ->maxLength(50),

                        Forms\Components\Textarea::make('special_notes')
                            ->rows(2)
                            ->maxLength(1000),
                    ])
                    ->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('species')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'dog' => 'info',
                        'cat' => 'warning',
                        'bird' => 'success',
                        'rabbit' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('breed')
                    ->placeholder('Not specified'),

                Tables\Columns\TextColumn::make('gender')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'male' => 'info',
                        'female' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('age')
                    ->placeholder('Unknown'),

                Tables\Columns\TextColumn::make('appointments_count')
                    ->counts('appointments')
                    ->label('Appointments')
                    ->badge()
                    ->color('success'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('species')
                    ->options([
                        'dog' => 'Dog',
                        'cat' => 'Cat',
                        'bird' => 'Bird',
                        'rabbit' => 'Rabbit',
                        'hamster' => 'Hamster',
                        'fish' => 'Fish',
                        'turtle' => 'Turtle',
                        'other' => 'Other',
                    ]),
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
