<?php

namespace App\Filament\Cashier\Resources\AppointmentBookingResource\Pages;

use App\Filament\Cashier\Resources\AppointmentBookingResource;
use App\Services\AppointmentBookingService;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;

class CreateAppointmentBooking extends CreateRecord
{
    protected static string $resource = AppointmentBookingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $bookingService = app(AppointmentBookingService::class);

        $date = Carbon::parse($data['appointment_date']);

        // Calculate queue position
        $queueData = $bookingService->calculateQueuePosition($data['vet_id'], $date);

        // Calculate fees
        $fees = $bookingService->calculateFees($data['service_type_id']);

        return array_merge($data, [
            'appointment_number' => \App\Models\Appointment::generateAppointmentNumber(),
            'queue_number' => $queueData['queue_number'],
            'estimated_start_time' => $queueData['estimated_start_time'],
            'consultation_fee' => $fees['consultation_fee'],
            'channeling_fee' => $fees['channeling_fee'],
            'services_total' => 0,
            'medicines_total' => 0,
            'grand_total' => $fees['channeling_fee'],
            'total_amount' => $fees['total_amount'],
            'status' => 'booked',
            'payment_status' => 'pending',
        ]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
