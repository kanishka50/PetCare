<?php

namespace App\Filament\Pharmacy\Resources\MedicineStockResource\Pages;

use App\Filament\Pharmacy\Resources\MedicineStockResource;
use Filament\Resources\Pages\ViewRecord;

class ViewMedicineStock extends ViewRecord
{
    protected static string $resource = MedicineStockResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
