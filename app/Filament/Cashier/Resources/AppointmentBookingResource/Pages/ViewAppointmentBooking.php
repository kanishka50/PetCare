<?php

namespace App\Filament\Cashier\Resources\AppointmentBookingResource\Pages;

use App\Filament\Cashier\Resources\AppointmentBookingResource;
use App\Models\Appointment;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ViewRecord;

class ViewAppointmentBooking extends ViewRecord
{
    protected static string $resource = AppointmentBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cancel')
                ->label('Cancel Appointment')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Cancel Appointment')
                ->modalDescription('Are you sure you want to cancel this appointment?')
                ->form([
                    Forms\Components\Textarea::make('cancellation_reason')
                        ->label('Reason for Cancellation')
                        ->required()
                        ->rows(2),
                ])
                ->action(function (array $data) {
                    $this->record->markCancelled($data['cancellation_reason']);
                    return redirect($this->getResource()::getUrl('index'));
                })
                ->visible(fn () => $this->record->status === Appointment::STATUS_BOOKED),
        ];
    }
}
