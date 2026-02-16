<?php

namespace App\Filament\Pharmacy\Resources\PrescriptionResource\Pages;

use App\Filament\Pharmacy\Resources\PrescriptionResource;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ViewRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class ViewPrescription extends ViewRecord
{
    protected static string $resource = PrescriptionResource::class;

    protected function getHeaderActions(): array
    {
        $pendingItemsCount = $this->record->items()->where('is_dispensed', false)->count();
        $totalItemsCount = $this->record->items()->count();

        return [
            // Show status when no items to dispense
            Actions\Action::make('no_items')
                ->label('No Medicines Prescribed')
                ->icon('heroicon-o-information-circle')
                ->color('gray')
                ->disabled()
                ->visible(fn () => $totalItemsCount === 0),

            // Show fully dispensed status
            Actions\Action::make('fully_dispensed')
                ->label('Fully Dispensed')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->disabled()
                ->visible(fn () => $totalItemsCount > 0 && $pendingItemsCount === 0),

            // Dispense All Items button
            Actions\Action::make('dispense_all')
                ->label('Dispense All Items')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->size('lg')
                ->action(function () {
                    $record = $this->record;
                    $pendingItems = $record->items()->where('is_dispensed', false)->get();

                    // Check stock before dispensing
                    foreach ($pendingItems as $item) {
                        if ($item->variant && !$item->variant->hasEnoughStock($item->dispense_quantity)) {
                            Notification::make()
                                ->title('Insufficient Stock')
                                ->body('Not enough stock for ' . ($item->medicine?->name ?? $item->medicine_name) . '. Please dispense items individually.')
                                ->danger()
                                ->send();
                            return;
                        }
                    }

                    foreach ($pendingItems as $item) {
                        $item->markDispensed($item->dispense_quantity, Auth::id());
                    }

                    Notification::make()
                        ->title('All Items Dispensed')
                        ->body('All prescription items have been dispensed successfully.')
                        ->success()
                        ->send();

                    return redirect()->to(PrescriptionResource::getUrl('index'));
                })
                ->requiresConfirmation()
                ->modalHeading('Dispense All Items')
                ->modalDescription(fn () => "Are you sure you want to dispense all {$pendingItemsCount} remaining items? This will deduct stock for each item.")
                ->visible(fn () => $pendingItemsCount > 0),

            // Dispense Individual Item button
            Actions\Action::make('dispense_single')
                ->label('Dispense Individual Item')
                ->icon('heroicon-o-plus-circle')
                ->color('primary')
                ->form([
                    Forms\Components\Select::make('item_id')
                        ->label('Select Item to Dispense')
                        ->options(function () {
                            return $this->record->items()
                                ->where('is_dispensed', false)
                                ->with(['medicine', 'variant'])
                                ->get()
                                ->mapWithKeys(function ($item) {
                                    $label = $item->medicine?->name ?? $item->medicine_name ?? 'Unknown Medicine';
                                    if ($item->variant) {
                                        $label .= ' - ' . $item->variant->variant_name;
                                        $label .= ' (Stock: ' . $item->variant->stock_quantity . ')';
                                    }
                                    $label .= ' | Qty: ' . $item->dispense_quantity;
                                    return [$item->id => $label];
                                });
                        })
                        ->required()
                        ->live(),

                    Forms\Components\TextInput::make('quantity')
                        ->label('Quantity to Dispense')
                        ->numeric()
                        ->required()
                        ->minValue(1)
                        ->default(function (Forms\Get $get) {
                            $itemId = $get('item_id');
                            if ($itemId) {
                                $item = PrescriptionItem::find($itemId);
                                return $item ? $item->remaining_quantity : 1;
                            }
                            return 1;
                        }),
                ])
                ->action(function (array $data) {
                    $item = PrescriptionItem::find($data['item_id']);

                    if ($item) {
                        // Check stock availability
                        if ($item->variant && !$item->variant->hasEnoughStock($data['quantity'])) {
                            Notification::make()
                                ->title('Insufficient Stock')
                                ->body('Not enough stock available for ' . ($item->medicine?->name ?? $item->medicine_name))
                                ->danger()
                                ->send();
                            return;
                        }

                        $item->markDispensed($data['quantity'], Auth::id());

                        Notification::make()
                            ->title('Item Dispensed')
                            ->body(($item->medicine?->name ?? $item->medicine_name) . ' has been dispensed.')
                            ->success()
                            ->send();
                    }
                })
                ->visible(fn () => $pendingItemsCount > 0),

            // Mark Complete Manually (for prescriptions without medicines)
            Actions\Action::make('mark_complete')
                ->label('Mark as Complete')
                ->icon('heroicon-o-check')
                ->color('warning')
                ->action(function () {
                    $this->record->update(['status' => Prescription::STATUS_DISPENSED]);

                    // Update appointment prescription status
                    if ($this->record->appointment) {
                        $this->record->appointment->updatePrescriptionStatus();
                    }

                    Notification::make()
                        ->title('Prescription Completed')
                        ->body('Prescription has been marked as complete.')
                        ->success()
                        ->send();

                    return redirect()->to(PrescriptionResource::getUrl('index'));
                })
                ->requiresConfirmation()
                ->modalHeading('Mark Prescription Complete')
                ->modalDescription('This will mark the prescription as fully dispensed without any stock deduction.')
                ->visible(fn () => $totalItemsCount === 0 && $this->record->status !== Prescription::STATUS_DISPENSED),
        ];
    }
}
