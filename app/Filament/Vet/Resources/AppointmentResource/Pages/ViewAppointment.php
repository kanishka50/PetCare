<?php

namespace App\Filament\Vet\Resources\AppointmentResource\Pages;

use App\Filament\Vet\Resources\AppointmentResource;
use App\Filament\Vet\Resources\PetResource;
use App\Filament\Vet\Resources\PrescriptionResource;
use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\ServiceType;
use App\Models\PetVaccination;
use App\Models\Prescription;
use App\Models\Medicine;
use App\Models\MedicineVariant;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ViewRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class ViewAppointment extends ViewRecord
{
    protected static string $resource = AppointmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Group clinical actions into a dropdown to prevent button overflow
            Actions\ActionGroup::make([
                // Manage Services Action (Add/Edit/Delete)
                Actions\Action::make('manage_services')
                    ->label('Manage Services')
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->color('primary')
                    ->modalWidth('4xl')
                    ->fillForm(function () {
                        return [
                            'services' => $this->record->services->map(function ($service) {
                                return [
                                    'id' => $service->id,
                                    'service_type_id' => $service->service_type_id,
                                    'quantity' => $service->quantity,
                                    'unit_price' => $service->unit_price,
                                    'notes' => $service->notes,
                                ];
                            })->toArray(),
                        ];
                    })
                    ->form([
                        Forms\Components\Repeater::make('services')
                            ->schema([
                                Forms\Components\Hidden::make('id'),

                                Forms\Components\Select::make('service_type_id')
                                    ->label('Service')
                                    ->options(ServiceType::query()->where('is_active', true)->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (Forms\Set $set, $state) {
                                        if ($state) {
                                            $service = ServiceType::find($state);
                                            if ($service) {
                                                $set('unit_price', $service->fee);
                                            }
                                        }
                                    })
                                    ->columnSpan(2),

                                Forms\Components\TextInput::make('quantity')
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->minValue(1),

                                Forms\Components\TextInput::make('unit_price')
                                    ->label('Unit Price')
                                    ->numeric()
                                    ->required()
                                    ->prefix('Rs.')
                                    ->disabled()
                                    ->dehydrated(),

                                Forms\Components\Textarea::make('notes')
                                    ->label('Notes')
                                    ->rows(1)
                                    ->placeholder('Optional notes')
                                    ->columnSpanFull(),
                            ])
                            ->columns(4)
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(function (array $state): ?string {
                                if (empty($state['service_type_id'])) {
                                    return 'New Service';
                                }
                                $service = ServiceType::find($state['service_type_id']);
                                $name = $service ? $service->name : 'Unknown';
                                if (!empty($state['quantity']) && !empty($state['unit_price'])) {
                                    $name .= ' - Rs. ' . number_format($state['quantity'] * $state['unit_price'], 2);
                                }
                                return $name;
                            })
                            ->addActionLabel('Add Service'),
                    ])
                    ->action(function (array $data) {
                        // Get existing service IDs
                        $existingServiceIds = $this->record->services()->pluck('id')->toArray();
                        $updatedServiceIds = [];

                        // Update/create services
                        if (!empty($data['services'])) {
                            foreach ($data['services'] as $serviceData) {
                                if (!empty($serviceData['id'])) {
                                    // Update existing service
                                    $service = AppointmentService::find($serviceData['id']);
                                    if ($service) {
                                        $service->update([
                                            'service_type_id' => $serviceData['service_type_id'],
                                            'quantity' => $serviceData['quantity'],
                                            'unit_price' => $serviceData['unit_price'],
                                            'subtotal' => $serviceData['quantity'] * $serviceData['unit_price'],
                                            'notes' => $serviceData['notes'] ?? null,
                                        ]);
                                        $updatedServiceIds[] = $serviceData['id'];
                                    }
                                } else {
                                    // Create new service
                                    $newService = AppointmentService::create([
                                        'appointment_id' => $this->record->id,
                                        'service_type_id' => $serviceData['service_type_id'],
                                        'quantity' => $serviceData['quantity'],
                                        'unit_price' => $serviceData['unit_price'],
                                        'notes' => $serviceData['notes'] ?? null,
                                        'performed_by' => Auth::id(),
                                    ]);
                                    $updatedServiceIds[] = $newService->id;
                                }
                            }
                        }

                        // Delete removed services
                        $servicesToDelete = array_diff($existingServiceIds, $updatedServiceIds);
                        if (!empty($servicesToDelete)) {
                            AppointmentService::whereIn('id', $servicesToDelete)->delete();
                            // Recalculate totals after deletion
                            $this->record->recalculateTotals();
                        }

                        Notification::make()
                            ->title('Services Updated')
                            ->body('Services have been updated successfully.')
                            ->success()
                            ->send();

                        $this->redirect(AppointmentResource::getUrl('view', ['record' => $this->record->id]));
                    })
                    ->visible(fn () => $this->record->status === Appointment::STATUS_BOOKED),

                // Manage Vaccinations Action (Add/Edit/Delete)
                Actions\Action::make('manage_vaccinations')
                    ->label('Manage Vaccinations')
                    ->icon('heroicon-o-shield-check')
                    ->color('success')
                    ->modalWidth('5xl')
                    ->fillForm(function () {
                        // Get vaccinations recorded during this appointment
                        $vaccinations = PetVaccination::where('appointment_id', $this->record->id)->get();
                        return [
                            'vaccinations' => $vaccinations->map(function ($vaccination) {
                                return [
                                    'id' => $vaccination->id,
                                    'appointment_service_id' => $vaccination->appointment_service_id,
                                    'service_type_id' => $vaccination->appointmentService?->service_type_id,
                                    'vaccine_name' => $vaccination->vaccine_name,
                                    'date_administered' => $vaccination->date_administered,
                                    'next_due_date' => $vaccination->next_due_date,
                                    'batch_number' => $vaccination->batch_number,
                                    'notes' => $vaccination->notes,
                                ];
                            })->toArray(),
                        ];
                    })
                    ->form([
                        Forms\Components\Repeater::make('vaccinations')
                            ->schema([
                                Forms\Components\Hidden::make('id'),
                                Forms\Components\Hidden::make('appointment_service_id'),

                                Forms\Components\Select::make('service_type_id')
                                    ->label('Billing Service')
                                    ->options(ServiceType::query()->where('is_active', true)->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Select service for billing (auto-adds to Services)')
                                    ->columnSpan(2),

                                Forms\Components\TextInput::make('vaccine_name')
                                    ->label('Vaccine Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g., Rabies, Distemper, Parvo')
                                    ->columnSpan(2),

                                Forms\Components\DatePicker::make('date_administered')
                                    ->label('Date Administered')
                                    ->required()
                                    ->default(now()),

                                Forms\Components\DatePicker::make('next_due_date')
                                    ->label('Next Due Date')
                                    ->helperText('For booster reminder'),

                                Forms\Components\TextInput::make('batch_number')
                                    ->label('Batch Number')
                                    ->maxLength(100)
                                    ->placeholder('Optional'),

                                Forms\Components\Textarea::make('notes')
                                    ->label('Notes')
                                    ->rows(1)
                                    ->placeholder('Optional notes')
                                    ->columnSpanFull(),
                            ])
                            ->columns(4)
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(function (array $state): ?string {
                                if (empty($state['vaccine_name'])) {
                                    return 'New Vaccination';
                                }
                                $label = $state['vaccine_name'];
                                if (!empty($state['date_administered'])) {
                                    $date = is_string($state['date_administered'])
                                        ? $state['date_administered']
                                        : $state['date_administered']->format('Y-m-d');
                                    $label .= ' - ' . $date;
                                }
                                return $label;
                            })
                            ->addActionLabel('Add Vaccination'),
                    ])
                    ->action(function (array $data) {
                        // Get existing vaccination IDs for this appointment
                        $existingVaccinationIds = PetVaccination::where('appointment_id', $this->record->id)
                            ->pluck('id')
                            ->toArray();
                        $updatedVaccinationIds = [];

                        // Update/create vaccinations
                        if (!empty($data['vaccinations'])) {
                            foreach ($data['vaccinations'] as $vaccinationData) {
                                $appointmentServiceId = $vaccinationData['appointment_service_id'] ?? null;

                                // If a service type is selected and no existing service link, create the service
                                if (!empty($vaccinationData['service_type_id']) && empty($appointmentServiceId)) {
                                    $serviceType = ServiceType::find($vaccinationData['service_type_id']);
                                    if ($serviceType) {
                                        $newService = AppointmentService::create([
                                            'appointment_id' => $this->record->id,
                                            'service_type_id' => $serviceType->id,
                                            'quantity' => 1,
                                            'unit_price' => $serviceType->fee,
                                            'notes' => 'Vaccination: ' . $vaccinationData['vaccine_name'],
                                            'performed_by' => Auth::id(),
                                        ]);
                                        $appointmentServiceId = $newService->id;
                                    }
                                }

                                if (!empty($vaccinationData['id'])) {
                                    // Update existing vaccination
                                    $vaccination = PetVaccination::find($vaccinationData['id']);
                                    if ($vaccination) {
                                        $vaccination->update([
                                            'vaccine_name' => $vaccinationData['vaccine_name'],
                                            'date_administered' => $vaccinationData['date_administered'],
                                            'next_due_date' => $vaccinationData['next_due_date'] ?? null,
                                            'batch_number' => $vaccinationData['batch_number'] ?? null,
                                            'notes' => $vaccinationData['notes'] ?? null,
                                            'appointment_service_id' => $appointmentServiceId,
                                        ]);
                                        $updatedVaccinationIds[] = $vaccinationData['id'];
                                    }
                                } else {
                                    // Create new vaccination
                                    $newVaccination = PetVaccination::create([
                                        'pet_id' => $this->record->pet_id,
                                        'vet_id' => Auth::id(),
                                        'appointment_id' => $this->record->id,
                                        'appointment_service_id' => $appointmentServiceId,
                                        'vaccine_name' => $vaccinationData['vaccine_name'],
                                        'date_administered' => $vaccinationData['date_administered'],
                                        'next_due_date' => $vaccinationData['next_due_date'] ?? null,
                                        'batch_number' => $vaccinationData['batch_number'] ?? null,
                                        'notes' => $vaccinationData['notes'] ?? null,
                                    ]);
                                    $updatedVaccinationIds[] = $newVaccination->id;
                                }
                            }
                        }

                        // Delete removed vaccinations (and their linked services if any)
                        $vaccinationsToDelete = array_diff($existingVaccinationIds, $updatedVaccinationIds);
                        if (!empty($vaccinationsToDelete)) {
                            // Get the linked service IDs before deleting
                            $linkedServiceIds = PetVaccination::whereIn('id', $vaccinationsToDelete)
                                ->whereNotNull('appointment_service_id')
                                ->pluck('appointment_service_id')
                                ->toArray();

                            // Delete vaccinations
                            PetVaccination::whereIn('id', $vaccinationsToDelete)->delete();

                            // Delete linked services
                            if (!empty($linkedServiceIds)) {
                                AppointmentService::whereIn('id', $linkedServiceIds)->delete();
                            }
                        }

                        // Recalculate appointment totals
                        $this->record->recalculateTotals();

                        Notification::make()
                            ->title('Vaccinations Updated')
                            ->body('Vaccination records have been updated successfully.')
                            ->success()
                            ->send();

                        $this->redirect(AppointmentResource::getUrl('view', ['record' => $this->record->id]));
                    })
                    ->visible(fn () => $this->record->status === Appointment::STATUS_BOOKED),

                // Add Consultation Notes Action
                Actions\Action::make('add_notes')
                    ->label('Add/Edit Notes')
                    ->icon('heroicon-o-pencil-square')
                    ->color('gray')
                    ->form([
                        Forms\Components\Textarea::make('notes')
                            ->label('Consultation Notes')
                            ->required()
                            ->rows(5)
                            ->default(fn () => $this->record->notes)
                            ->placeholder('Enter consultation findings, observations, and recommendations...'),
                    ])
                    ->action(function (array $data) {
                        $this->record->update([
                            'notes' => $data['notes'],
                        ]);

                        Notification::make()
                            ->title('Notes Updated')
                            ->body('Consultation notes have been saved.')
                            ->success()
                            ->send();
                    })
                    ->visible(fn () => in_array($this->record->status, [Appointment::STATUS_BOOKED, Appointment::STATUS_CONSULTED])),

                // Manage Prescription Action (Create/Edit)
                Actions\Action::make('manage_prescription')
                    ->label(fn () => $this->record->prescriptions()->exists() ? 'Manage Prescription' : 'Write Prescription')
                    ->icon('heroicon-o-document-text')
                    ->color('warning')
                    ->modalWidth('5xl')
                    ->fillForm(function () {
                        $prescription = $this->record->prescriptions()->with('items.variant')->first();
                        if (!$prescription) {
                            return [
                                'valid_until' => now()->addDays(30),
                                'items' => [],
                            ];
                        }

                        return [
                            'diagnosis' => $prescription->diagnosis,
                            'instructions' => $prescription->instructions,
                            'valid_until' => $prescription->valid_until,
                            'items' => $prescription->items->map(function ($item) {
                                return [
                                    'id' => $item->id,
                                    'medicine_id' => $item->medicine_id,
                                    'variant_id' => $item->variant_id,
                                    'medicine_name' => $item->medicine_name,
                                    'dosage' => $item->dosage,
                                    'frequency' => $item->frequency,
                                    'duration' => $item->duration,
                                    'dispense_quantity' => $item->dispense_quantity,
                                    'unit_price' => $item->unit_price,
                                    'unit_label' => $item->variant?->unit,
                                    'special_instructions' => $item->special_instructions,
                                ];
                            })->toArray(),
                        ];
                    })
                    ->form([
                        Forms\Components\Section::make('Diagnosis & Instructions')
                            ->schema([
                                Forms\Components\Textarea::make('diagnosis')
                                    ->label('Diagnosis')
                                    ->required()
                                    ->rows(2)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('instructions')
                                    ->label('General Instructions')
                                    ->rows(2)
                                    ->columnSpanFull(),

                                Forms\Components\DatePicker::make('valid_until')
                                    ->label('Valid Until')
                                    ->required(),
                            ]),

                        Forms\Components\Section::make('Prescribed Medicines')
                            ->description('Add medicines to prescribe for this patient')
                            ->schema([
                                Forms\Components\Repeater::make('items')
                                    ->schema([
                                        Forms\Components\Hidden::make('id'),

                                        Forms\Components\Select::make('medicine_id')
                                            ->label('Medicine')
                                            ->options(Medicine::query()->where('is_active', true)->pluck('name', 'id'))
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->live()
                                            ->afterStateUpdated(function (Forms\Set $set, $state) {
                                                $set('variant_id', null);
                                                $set('unit_price', null);
                                                $set('unit_label', null);
                                                if ($state) {
                                                    $medicine = Medicine::find($state);
                                                    if ($medicine) {
                                                        $set('medicine_name', $medicine->full_name ?? $medicine->name);
                                                    }
                                                }
                                            })
                                            ->columnSpan(2),

                                        Forms\Components\Select::make('variant_id')
                                            ->label('Variant/Pack')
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
                                                        $label .= ' (Stock: ' . $variant->stock_quantity . ' ' . $variant->unit . ')';
                                                        $label .= ' - Rs. ' . number_format($variant->unit_price, 2) . '/' . $variant->unit;
                                                        return [$variant->id => $label];
                                                    });
                                            })
                                            ->required()
                                            ->searchable()
                                            ->live()
                                            ->afterStateUpdated(function (Forms\Set $set, $state) {
                                                if ($state) {
                                                    $variant = MedicineVariant::find($state);
                                                    if ($variant) {
                                                        $set('unit_price', $variant->unit_price);
                                                        $set('unit_label', $variant->unit);
                                                    }
                                                }
                                            })
                                            ->columnSpan(2),

                                        Forms\Components\Hidden::make('medicine_name'),
                                        Forms\Components\Hidden::make('unit_price'),
                                        Forms\Components\Hidden::make('unit_label'),

                                        Forms\Components\TextInput::make('dosage')
                                            ->label('Dosage')
                                            ->numeric()
                                            ->placeholder('e.g., 1')
                                            ->suffix(fn (Forms\Get $get) => $get('unit_label') ?: 'unit(s)')
                                            ->helperText('Per dose'),

                                        Forms\Components\TextInput::make('frequency')
                                            ->label('Frequency')
                                            ->placeholder('e.g., 3x daily')
                                            ->maxLength(100)
                                            ->helperText('How often'),

                                        Forms\Components\TextInput::make('duration')
                                            ->label('Duration')
                                            ->placeholder('e.g., 7 days')
                                            ->maxLength(100)
                                            ->helperText('How long'),

                                        Forms\Components\TextInput::make('dispense_quantity')
                                            ->label('Qty to Dispense')
                                            ->numeric()
                                            ->required()
                                            ->minValue(1)
                                            ->default(1)
                                            ->suffix(fn (Forms\Get $get) => $get('unit_label') ?: 'unit(s)')
                                            ->helperText('Total to give'),

                                        Forms\Components\Textarea::make('special_instructions')
                                            ->label('Special Instructions')
                                            ->rows(1)
                                            ->placeholder('e.g., Take after meals')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(4)
                                    ->defaultItems(0)
                                    ->reorderable(false)
                                    ->collapsible()
                                    ->itemLabel(function (array $state): ?string {
                                        if (empty($state['medicine_id'])) {
                                            return 'New Medicine';
                                        }
                                        $medicine = Medicine::find($state['medicine_id']);
                                        $name = $medicine ? $medicine->name : 'Unknown';
                                        if (!empty($state['dispense_quantity']) && !empty($state['unit_label'])) {
                                            $name .= ' - ' . $state['dispense_quantity'] . ' ' . $state['unit_label'];
                                        }
                                        return $name;
                                    })
                                    ->addActionLabel('Add Medicine'),
                            ]),
                    ])
                    ->action(function (array $data) {
                        $prescription = $this->record->prescriptions()->first();

                        if ($prescription) {
                            // Update existing prescription
                            $prescription->update([
                                'diagnosis' => $data['diagnosis'],
                                'instructions' => $data['instructions'] ?? null,
                                'valid_until' => $data['valid_until'],
                            ]);

                            // Get existing item IDs
                            $existingItemIds = $prescription->items()->pluck('id')->toArray();
                            $updatedItemIds = [];

                            // Update/create prescription items
                            if (!empty($data['items'])) {
                                foreach ($data['items'] as $item) {
                                    $unitPrice = $item['unit_price'] ?? 0;
                                    $dispenseQty = $item['dispense_quantity'] ?? 1;

                                    if (!empty($item['id'])) {
                                        // Update existing item
                                        $prescription->items()->where('id', $item['id'])->update([
                                            'medicine_id' => $item['medicine_id'],
                                            'variant_id' => $item['variant_id'],
                                            'medicine_name' => $item['medicine_name'] ?? Medicine::find($item['medicine_id'])?->name,
                                            'dosage' => $item['dosage'] ?? null,
                                            'frequency' => $item['frequency'] ?? null,
                                            'duration' => $item['duration'] ?? null,
                                            'dispense_quantity' => $dispenseQty,
                                            'unit_price' => $unitPrice,
                                            'subtotal' => $unitPrice * $dispenseQty,
                                            'special_instructions' => $item['special_instructions'] ?? null,
                                        ]);
                                        $updatedItemIds[] = $item['id'];
                                    } else {
                                        // Create new item
                                        $newItem = $prescription->items()->create([
                                            'medicine_id' => $item['medicine_id'],
                                            'variant_id' => $item['variant_id'],
                                            'medicine_name' => $item['medicine_name'] ?? Medicine::find($item['medicine_id'])?->name,
                                            'dosage' => $item['dosage'] ?? null,
                                            'frequency' => $item['frequency'] ?? null,
                                            'duration' => $item['duration'] ?? null,
                                            'dispense_quantity' => $dispenseQty,
                                            'unit_price' => $unitPrice,
                                            'subtotal' => $unitPrice * $dispenseQty,
                                            'special_instructions' => $item['special_instructions'] ?? null,
                                        ]);
                                        $updatedItemIds[] = $newItem->id;
                                    }
                                }
                            }

                            // Delete removed items
                            $itemsToDelete = array_diff($existingItemIds, $updatedItemIds);
                            if (!empty($itemsToDelete)) {
                                $prescription->items()->whereIn('id', $itemsToDelete)->delete();
                            }

                            $message = 'Prescription has been updated successfully.';
                        } else {
                            // Create new prescription
                            $prescription = Prescription::create([
                                'prescription_number' => Prescription::generatePrescriptionNumber(),
                                'appointment_id' => $this->record->id,
                                'pet_id' => $this->record->pet_id,
                                'customer_id' => $this->record->customer_id,
                                'vet_id' => Auth::id(),
                                'diagnosis' => $data['diagnosis'],
                                'instructions' => $data['instructions'] ?? null,
                                'valid_until' => $data['valid_until'],
                                'status' => Prescription::STATUS_DRAFT,
                            ]);

                            // Create prescription items
                            if (!empty($data['items'])) {
                                foreach ($data['items'] as $item) {
                                    $unitPrice = $item['unit_price'] ?? 0;
                                    $dispenseQty = $item['dispense_quantity'] ?? 1;

                                    $prescription->items()->create([
                                        'medicine_id' => $item['medicine_id'],
                                        'variant_id' => $item['variant_id'],
                                        'medicine_name' => $item['medicine_name'] ?? Medicine::find($item['medicine_id'])?->name,
                                        'dosage' => $item['dosage'] ?? null,
                                        'frequency' => $item['frequency'] ?? null,
                                        'duration' => $item['duration'] ?? null,
                                        'dispense_quantity' => $dispenseQty,
                                        'unit_price' => $unitPrice,
                                        'subtotal' => $unitPrice * $dispenseQty,
                                        'special_instructions' => $item['special_instructions'] ?? null,
                                    ]);
                                }
                            }

                            $message = 'Prescription ' . $prescription->prescription_number . ' has been created.';
                        }

                        // Recalculate appointment totals
                        $this->record->recalculateTotals();

                        Notification::make()
                            ->title($prescription->wasRecentlyCreated ? 'Prescription Created' : 'Prescription Updated')
                            ->body($message)
                            ->success()
                            ->send();

                        $this->redirect(AppointmentResource::getUrl('view', ['record' => $this->record->id]));
                    })
                    ->visible(fn () => $this->record->status === Appointment::STATUS_BOOKED &&
                        (!$this->record->prescriptions()->exists() || $this->record->prescriptions()->first()?->isDraft())),
            ])
                ->label('Clinical Actions')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('primary')
                ->button()
                ->visible(fn () => $this->record->status === Appointment::STATUS_BOOKED),

            // Complete Consultation Action - Standalone button (important action)
            Actions\Action::make('complete_consultation')
                ->label('Complete Consultation')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Complete Consultation')
                ->modalDescription('This will mark the consultation as complete and send the patient to the cashier for payment. Are you sure?')
                ->modalSubmitActionLabel('Yes, Complete')
                ->action(function () {
                    $this->record->markConsulted();

                    Notification::make()
                        ->title('Consultation Completed')
                        ->body('The appointment has been sent to the cashier for billing.')
                        ->success()
                        ->send();

                    return redirect()->to(AppointmentResource::getUrl('index'));
                })
                ->visible(fn () => $this->record->status === Appointment::STATUS_BOOKED),

            // View Prescription (if exists and not draft - issued or dispensed)
            Actions\Action::make('view_prescription')
                ->label('View Prescription')
                ->icon('heroicon-o-eye')
                ->color('info')
                ->url(fn () => $this->record->prescriptions()->first()
                    ? PrescriptionResource::getUrl('view', ['record' => $this->record->prescriptions()->first()->id])
                    : null)
                ->visible(fn () => $this->record->prescriptions()->exists() &&
                    !$this->record->prescriptions()->first()?->isDraft()),

            // View Pet Medical History - Standalone button (navigation action)
            Actions\Action::make('view_pet_history')
                ->label('Pet History')
                ->icon('heroicon-o-heart')
                ->color('gray')
                ->url(fn () => PetResource::getUrl('view', ['record' => $this->record->pet_id])),
        ];
    }
}
