<?php

namespace App\Filament\Admin\Resources\MedicineCategoryResource\Pages;

use App\Filament\Admin\Resources\MedicineCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMedicineCategory extends EditRecord
{
    protected static string $resource = MedicineCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
