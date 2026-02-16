<?php

namespace App\Filament\Pharmacy\Resources\PrescriptionResource\Pages;

use App\Filament\Pharmacy\Resources\PrescriptionResource;
use Filament\Resources\Pages\ListRecords;

class ListPrescriptions extends ListRecords
{
    protected static string $resource = PrescriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
