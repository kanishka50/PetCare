<?php

namespace App\Filament\Cashier\Resources\CustomerResource\Pages;

use App\Filament\Cashier\Resources\CustomerResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set default password
        $data['password'] = Hash::make('password');

        // Set role as customer
        $data['role'] = 'customer';

        // Auto-verify email for cashier-created customers
        $data['email_verified_at'] = now();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
