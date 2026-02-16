<?php

namespace App\Filament\Admin\Resources\MedicineCategoryResource\Pages;

use App\Filament\Admin\Resources\MedicineCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMedicineCategories extends ListRecords
{
    protected static string $resource = MedicineCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
