<?php

namespace App\Filament\Admin\Resources\VetResource\RelationManagers;

use App\Models\ServiceType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ServicesRelationManager extends RelationManager
{
    protected static string $relationship = 'vetServices';

    protected static ?string $title = 'Services Offered';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('service_type_id')
                    ->label('Service Type')
                    ->options(ServiceType::query()->where('is_active', true)->pluck('name', 'id'))
                    ->required()
                    ->searchable(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('service_type_id')
            ->columns([
                Tables\Columns\TextColumn::make('serviceType.name')
                    ->label('Service'),

                Tables\Columns\TextColumn::make('serviceType.duration_minutes')
                    ->label('Duration')
                    ->suffix(' mins'),

                Tables\Columns\TextColumn::make('serviceType.fee')
                    ->label('Fee')
                    ->money('LKR'),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
            ])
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
