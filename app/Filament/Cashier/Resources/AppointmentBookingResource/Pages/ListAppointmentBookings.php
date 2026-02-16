<?php

namespace App\Filament\Cashier\Resources\AppointmentBookingResource\Pages;

use App\Filament\Cashier\Resources\AppointmentBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAppointmentBookings extends ListRecords
{
    protected static string $resource = AppointmentBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Book Appointment'),
        ];
    }
}
