<?php

namespace App\Filament\Vet\Resources;

use App\Filament\Vet\Resources\ScheduleResource\Pages;
use App\Models\VetSchedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ScheduleResource extends Resource
{
    protected static ?string $model = VetSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'My Schedule';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('vet_id', Auth::id());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Schedule Details')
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
                            ->default(true)
                            ->reactive(),

                        Forms\Components\TimePicker::make('start_time')
                            ->required()
                            ->visible(fn (Forms\Get $get) => $get('is_working')),

                        Forms\Components\TimePicker::make('end_time')
                            ->required()
                            ->after('start_time')
                            ->visible(fn (Forms\Get $get) => $get('is_working')),

                        Forms\Components\TextInput::make('max_appointments')
                            ->numeric()
                            ->minValue(1)
                            ->default(10)
                            ->visible(fn (Forms\Get $get) => $get('is_working')),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('day_of_week')
                    ->formatStateUsing(fn ($state) => [
                        0 => 'Sunday',
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                    ][$state])
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_working')
                    ->label('Working')
                    ->boolean(),

                Tables\Columns\TextColumn::make('start_time')
                    ->time(),

                Tables\Columns\TextColumn::make('end_time')
                    ->time(),

                Tables\Columns\TextColumn::make('max_appointments')
                    ->label('Max Appointments'),
            ])
            ->defaultSort('day_of_week')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSchedules::route('/'),
            'create' => Pages\CreateSchedule::route('/create'),
            'edit' => Pages\EditSchedule::route('/{record}/edit'),
        ];
    }
}
