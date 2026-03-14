<?php

namespace App\Filament\Vet\Resources;

use App\Filament\Vet\Resources\PrescriptionResource\Pages;
use App\Models\Prescription;
use App\Models\Medicine;
use App\Models\MedicineVariant;
use App\Models\Appointment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PrescriptionResource extends Resource
{
    protected static ?string $model = Prescription::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Prescriptions';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('vet_id', Auth::id());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Appointment & Patient')
                    ->schema([
                        Forms\Components\Select::make('appointment_id')
                            ->label('Appointment')
                            ->relationship(
                                'appointment',
                                'appointment_number',
                                fn ($query) => $query
                                    ->where('vet_id', Auth::id())
                                    ->whereIn('status', [Appointment::STATUS_BOOKED, Appointment::STATUS_CONSULTED])
                                    ->whereDoesntHave('prescriptions')
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->appointment_number} - {$record->customer->name} ({$record->pet->name})")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Forms\Set $set, $state) {
                                if ($state) {
                                    $appointment = Appointment::with(['pet', 'customer'])->find($state);
                                    if ($appointment) {
                                        $set('pet_id', $appointment->pet_id);
                                        $set('customer_id', $appointment->customer_id);
                                        $set('vet_id', Auth::id());
                                    }
                                }
                            })
                            ->disabledOn('edit'),

                        Forms\Components\Hidden::make('pet_id'),
                        Forms\Components\Hidden::make('customer_id'),
                        Forms\Components\Hidden::make('vet_id')->default(fn () => Auth::id()),

                        Forms\Components\TextInput::make('prescription_number')
                            ->default(fn () => Prescription::generatePrescriptionNumber())
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->disabled(),

                        Forms\Components\DatePicker::make('valid_until')
                            ->label('Valid Until')
                            ->default(now()->addDays(30))
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Diagnosis & Instructions')
                    ->schema([
                        Forms\Components\Textarea::make('diagnosis')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('instructions')
                            ->label('General Instructions')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Prescribed Medicines')
                    ->description('Add medicines to prescribe for this patient')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('medicine_id')
                                    ->label('Medicine')
                                    ->options(Medicine::query()->where('is_active', true)->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (Forms\Set $set, $state) {
                                        $set('variant_id', null);
                                        if ($state) {
                                            $medicine = Medicine::find($state);
                                            if ($medicine) {
                                                $set('medicine_name', $medicine->full_name);
                                            }
                                        }
                                    }),

                                Forms\Components\Hidden::make('medicine_name'),

                                Forms\Components\Select::make('variant_id')
                                    ->label('Variant/Pack Size')
                                    ->options(function (Forms\Get $get) {
                                        $medicineId = $get('medicine_id');
                                        if (!$medicineId) {
                                            return [];
                                        }
                                        return MedicineVariant::query()
                                            ->where('medicine_id', $medicineId)
                                            ->where('is_active', true)
                                            ->where('stock_quantity', '>', 0)
                                            ->get()
                                            ->mapWithKeys(function ($variant) {
                                                $label = $variant->variant_name;
                                                $label .= ' (Stock: ' . $variant->stock_quantity . ')';
                                                $label .= ' - Rs. ' . number_format($variant->unit_price, 2);
                                                return [$variant->id => $label];
                                            });
                                    })
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (Forms\Set $set, $state) {
                                        if ($state) {
                                            $variant = MedicineVariant::find($state);
                                            if ($variant) {
                                                $set('unit_price', $variant->unit_price);
                                            }
                                        }
                                    }),

                                Forms\Components\Grid::make(4)
                                    ->schema([
                                        Forms\Components\TextInput::make('dosage')
                                            ->label('Dosage')
                                            ->placeholder('e.g., 1 tablet')
                                            ->maxLength(100),

                                        Forms\Components\TextInput::make('frequency')
                                            ->label('Frequency')
                                            ->placeholder('e.g., 3 times daily')
                                            ->maxLength(100),

                                        Forms\Components\TextInput::make('duration')
                                            ->label('Duration')
                                            ->placeholder('e.g., 7 days')
                                            ->maxLength(100),

                                        Forms\Components\TextInput::make('quantity')
                                            ->label('Total Qty')
                                            ->numeric()
                                            ->minValue(1)
                                            ->default(1)
                                            ->helperText('Calculated quantity'),
                                    ]),

                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('dispense_quantity')
                                            ->label('Dispense Quantity')
                                            ->numeric()
                                            ->required()
                                            ->minValue(1)
                                            ->default(1)
                                            ->helperText('Actual quantity to dispense'),

                                        Forms\Components\Placeholder::make('unit_price_display')
                                            ->label('Unit Price')
                                            ->content(function (Forms\Get $get) {
                                                $variantId = $get('variant_id');
                                                if ($variantId) {
                                                    $variant = MedicineVariant::find($variantId);
                                                    return $variant ? 'Rs. ' . number_format($variant->unit_price, 2) : 'Rs. 0.00';
                                                }
                                                return 'Rs. 0.00';
                                            }),

                                        Forms\Components\Hidden::make('unit_price')
                                            ->default(0),
                                    ]),

                                Forms\Components\Textarea::make('special_instructions')
                                    ->label('Special Instructions')
                                    ->rows(2)
                                    ->placeholder('e.g., Take after meals, Store in refrigerator')
                                    ->columnSpanFull(),
                            ])
                            ->columns(1)
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(function (array $state): ?string {
                                if (empty($state['medicine_id'])) {
                                    return 'New Medicine';
                                }
                                $medicine = Medicine::find($state['medicine_id']);
                                $name = $medicine ? $medicine->name : 'Unknown';
                                if (!empty($state['dosage'])) {
                                    $name .= ' - ' . $state['dosage'];
                                }
                                if (!empty($state['frequency'])) {
                                    $name .= ' ' . $state['frequency'];
                                }
                                return $name;
                            })
                            ->addActionLabel('Add Medicine'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('prescription_number')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable(),

                Tables\Columns\TextColumn::make('pet.name')
                    ->label('Pet'),

                Tables\Columns\TextColumn::make('diagnosis')
                    ->limit(30)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Medicines'),

                Tables\Columns\TextColumn::make('valid_until')
                    ->date()
                    ->sortable()
                    ->color(fn (Prescription $record): string => $record->isExpired() ? 'danger' : 'success'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Prescription::STATUS_DRAFT => 'gray',
                        Prescription::STATUS_ISSUED => 'info',
                        Prescription::STATUS_PARTIALLY_DISPENSED => 'warning',
                        Prescription::STATUS_DISPENSED => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => Prescription::STATUSES[$state] ?? $state),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(Prescription::STATUSES),

                Tables\Filters\Filter::make('valid')
                    ->label('Valid Only')
                    ->query(fn (Builder $query) => $query->where('valid_until', '>=', now()->toDateString())),

                Tables\Filters\Filter::make('expired')
                    ->label('Expired Only')
                    ->query(fn (Builder $query) => $query->where('valid_until', '<', now()->toDateString())),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn (Prescription $record): bool => $record->isDraft()),
                Tables\Actions\Action::make('issue')
                    ->label('Issue Prescription')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Issue Prescription')
                    ->modalDescription('Are you sure you want to issue this prescription? Once issued, it cannot be edited.')
                    ->action(function (Prescription $record) {
                        $record->markAsIssued(Auth::id());
                    })
                    ->visible(fn (Prescription $record): bool => $record->isDraft() && $record->items()->count() > 0),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Prescription Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('prescription_number'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                Prescription::STATUS_DRAFT => 'gray',
                                Prescription::STATUS_ISSUED => 'info',
                                Prescription::STATUS_PARTIALLY_DISPENSED => 'warning',
                                Prescription::STATUS_DISPENSED => 'success',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('customer.name')->label('Customer'),
                        Infolists\Components\TextEntry::make('pet.name')->label('Pet'),
                        Infolists\Components\TextEntry::make('valid_until')->date(),
                        Infolists\Components\TextEntry::make('created_at')->dateTime(),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Diagnosis & Instructions')
                    ->schema([
                        Infolists\Components\TextEntry::make('diagnosis'),
                        Infolists\Components\TextEntry::make('instructions'),
                    ]),

                Infolists\Components\Section::make('Prescribed Medicines')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->schema([
                                Infolists\Components\TextEntry::make('medicine.name')
                                    ->label('Medicine'),
                                Infolists\Components\TextEntry::make('variant.variant_name')
                                    ->label('Variant'),
                                Infolists\Components\TextEntry::make('dosage'),
                                Infolists\Components\TextEntry::make('frequency'),
                                Infolists\Components\TextEntry::make('duration'),
                                Infolists\Components\TextEntry::make('dispense_quantity')
                                    ->label('Qty'),
                                Infolists\Components\TextEntry::make('unit_price')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('subtotal')
                                    ->money('LKR'),
                                Infolists\Components\TextEntry::make('special_instructions')
                                    ->columnSpanFull(),
                                Infolists\Components\IconEntry::make('is_dispensed')
                                    ->label('Dispensed')
                                    ->boolean(),
                            ])
                            ->columns(4),
                    ]),

                Infolists\Components\Section::make('Totals')
                    ->schema([
                        Infolists\Components\TextEntry::make('total_amount')
                            ->label('Total Amount')
                            ->money('LKR')
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large),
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
            'create' => Pages\CreatePrescription::route('/create'),
            'view' => Pages\ViewPrescription::route('/{record}'),
            'edit' => Pages\EditPrescription::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getEloquentQuery()
            ->where('status', Prescription::STATUS_DRAFT)
            ->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
