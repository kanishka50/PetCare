<?php

namespace App\Filament\Admin\Resources\MedicineCategoryResource\Pages;

use App\Filament\Admin\Resources\MedicineCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMedicineCategory extends CreateRecord
{
    protected static string $resource = MedicineCategoryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
