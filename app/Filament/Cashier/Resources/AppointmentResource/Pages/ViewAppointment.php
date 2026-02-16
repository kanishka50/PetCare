<?php

namespace App\Filament\Cashier\Resources\AppointmentResource\Pages;

use App\Filament\Cashier\Resources\AppointmentResource;
use App\Models\Appointment;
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
            Actions\Action::make('collect_payment')
                ->label('Collect Payment')
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->size('lg')
                ->form([
                    Forms\Components\Select::make('payment_method')
                        ->label('Payment Method')
                        ->options([
                            'cash' => 'Cash',
                            'card_pos' => 'Card (POS)',
                            'bank_transfer' => 'Bank Transfer',
                        ])
                        ->required(),
                ])
                ->action(function (array $data) {
                    $record = $this->record;

                    // Use the model's markCompleted method which handles prescriptions correctly
                    $record->markCompleted($data['payment_method'], Auth::id());

                    Notification::make()
                        ->title('Payment Collected Successfully!')
                        ->body("Payment of Rs. " . number_format($record->grand_total, 2) . " has been collected.")
                        ->success()
                        ->send();

                    return redirect()->to(AppointmentResource::getUrl('index'));
                })
                ->requiresConfirmation()
                ->modalHeading('Collect Payment')
                ->modalDescription(fn () => "Total Amount: Rs. " . number_format($this->record->grand_total, 2))
                ->visible(fn () => $this->record->status === Appointment::STATUS_CONSULTED),

            Actions\Action::make('print_receipt')
                ->label('Print Receipt')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->visible(fn () => $this->record->status === Appointment::STATUS_COMPLETED),
        ];
    }
}
