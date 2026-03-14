<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PrescriptionResource\Pages;
use App\Models\Prescription;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class PrescriptionResource extends Resource
{
    protected static ?string $model = Prescription::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Clinic Management';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Prescription Details')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'issued' => 'Issued',
                                'partially_dispensed' => 'Partially Dispensed',
                                'dispensed' => 'Dispensed',
                            ])
                            ->required(),

                        Forms\Components\DatePicker::make('valid_until'),

                        Forms\Components\Textarea::make('notes')
                            ->rows(3),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('prescription_number')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('appointment.customer.name')
                    ->label('Customer')
                    ->searchable(),

                Tables\Columns\TextColumn::make('appointment.pet.name')
                    ->label('Pet'),

                Tables\Columns\TextColumn::make('appointment.vet.name')
                    ->label('Veterinarian'),

                Tables\Columns\TextColumn::make('diagnosis')
                    ->limit(30),

                Tables\Columns\TextColumn::make('valid_until')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'issued' => 'info',
                        'partially_dispensed' => 'primary',
                        'dispensed' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'issued' => 'Issued',
                        'partially_dispensed' => 'Partially Dispensed',
                        'dispensed' => 'Dispensed',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Prescription Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('prescription_number'),
                        Infolists\Components\TextEntry::make('appointment.customer.name')->label('Customer'),
                        Infolists\Components\TextEntry::make('appointment.pet.name')->label('Pet'),
                        Infolists\Components\TextEntry::make('appointment.vet.name')->label('Veterinarian'),
                        Infolists\Components\TextEntry::make('valid_until')->date(),
                        Infolists\Components\TextEntry::make('status')->badge(),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Medical Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('diagnosis'),
                        Infolists\Components\TextEntry::make('treatment'),
                        Infolists\Components\TextEntry::make('notes'),
                    ]),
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
            'index' => Pages\ListPrescriptions::route('/'),
            'view' => Pages\ViewPrescription::route('/{record}'),
            'edit' => Pages\EditPrescription::route('/{record}/edit'),
        ];
    }
}
