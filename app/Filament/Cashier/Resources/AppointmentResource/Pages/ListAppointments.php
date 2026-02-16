<?php

namespace App\Filament\Cashier\Resources\AppointmentResource\Pages;

use App\Filament\Cashier\Resources\AppointmentResource;
use Filament\Resources\Pages\ListRecords;

class ListAppointments extends ListRecords
{
    protected static string $resource = AppointmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
