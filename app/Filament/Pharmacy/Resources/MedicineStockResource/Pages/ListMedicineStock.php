<?php

namespace App\Filament\Pharmacy\Resources\MedicineStockResource\Pages;

use App\Filament\Pharmacy\Resources\MedicineStockResource;
use Filament\Resources\Pages\ListRecords;

class ListMedicineStock extends ListRecords
{
    protected static string $resource = MedicineStockResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
