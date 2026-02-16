<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\ServiceType;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\VetSchedule;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AppointmentBookingService
{
    /**
     * Get all active service types.
     */
    public function getActiveServices(): Collection
    {
        return ServiceType::active()
            ->orderBy('name')
            ->get();
    }

    /**
     * Get services offered by a specific vet.
     */
    public function getServicesForVet(int $vetId): Collection
    {
        return ServiceType::active()
            ->whereHas('vetServices', function ($query) use ($vetId) {
                $query->where('vet_id', $vetId)
                    ->where('is_active', true);
            })
            ->orderBy('name')
            ->get();
    }

    /**
     * Get vets who offer a specific service.
     */
    public function getVetsForService(int $serviceTypeId): Collection
    {
        return User::where('role', 'vet')
            ->where('is_active', true)
            ->whereHas('vetServices', function ($query) use ($serviceTypeId) {
                $query->where('service_type_id', $serviceTypeId)
                    ->where('is_active', true);
            })
            ->with(['veterinarianProfile', 'vetSchedules'])
            ->withCount(['receivedVetReviews as reviews_count' => function ($query) {
                $query->where('is_reported', false);
            }])
            ->withAvg(['receivedVetReviews as reviews_avg' => function ($query) {
                $query->where('is_reported', false);
            }], 'rating')
            ->get();
    }

    /**
     * Get available dates for a vet and service within booking window.
     */
    public function getAvailableDates(int $vetId, int $serviceTypeId): array
    {
        $serviceType = ServiceType::findOrFail($serviceTypeId);
        $serviceDuration = $serviceType->duration_minutes;

        $advanceBookingDays = SystemSetting::getAdvanceBookingDays();
        $startDate = Carbon::tomorrow(); // Start from tomorrow
        $endDate = Carbon::today()->addDays($advanceBookingDays);

        $availableDates = [];

        // Get vet's schedule once
        $vetSchedules = VetSchedule::where('vet_id', $vetId)
            ->where('is_working', true)
            ->get()
            ->keyBy('day_of_week');

        $currentDate = $startDate->copy();

        while ($currentDate <= $endDate) {
            $dayOfWeek = $currentDate->dayOfWeek; // 0=Sunday, 6=Saturday

            // Check if vet works on this day
            if (isset($vetSchedules[$dayOfWeek])) {
                $schedule = $vetSchedules[$dayOfWeek];

                // Check if there's remaining capacity
                if ($this->hasRemainingCapacity($vetId, $currentDate, $serviceDuration, $schedule)) {
                    $availableDates[] = [
                        'date' => $currentDate->toDateString(),
                        'formatted' => $currentDate->format('l, F j, Y'),
                        'day_name' => $currentDate->format('l'),
                        'remaining_slots' => $this->getRemainingSlots($vetId, $currentDate, $serviceDuration, $schedule),
                    ];
                }
            }

            $currentDate->addDay();
        }

        return $availableDates;
    }

    /**
     * Check if a specific date has remaining capacity for the service.
     */
    public function hasRemainingCapacity(int $vetId, Carbon $date, int $serviceDuration, ?VetSchedule $schedule = null): bool
    {
        if (!$schedule) {
            $schedule = VetSchedule::where('vet_id', $vetId)
                ->where('day_of_week', $date->dayOfWeek)
                ->where('is_working', true)
                ->first();
        }

        if (!$schedule) {
            return false;
        }

        $totalMinutes = $this->calculateWorkingMinutes($schedule);
        $bookedMinutes = $this->getBookedMinutes($vetId, $date);

        return ($totalMinutes - $bookedMinutes) >= $serviceDuration;
    }

    /**
     * Calculate total working minutes for a schedule.
     */
    protected function calculateWorkingMinutes(VetSchedule $schedule): int
    {
        $startTime = Carbon::parse($schedule->start_time);
        $endTime = Carbon::parse($schedule->end_time);

        return $startTime->diffInMinutes($endTime);
    }

    /**
     * Get total booked minutes for a vet on a specific date.
     */
    protected function getBookedMinutes(int $vetId, Carbon $date): int
    {
        return Appointment::where('vet_id', $vetId)
            ->whereDate('appointment_date', $date)
            ->whereNotIn('status', ['cancelled'])
            ->join('service_types', 'appointments.service_type_id', '=', 'service_types.id')
            ->sum('service_types.duration_minutes');
    }

    /**
     * Get approximate remaining slots for display purposes.
     */
    protected function getRemainingSlots(int $vetId, Carbon $date, int $serviceDuration, VetSchedule $schedule): int
    {
        $totalMinutes = $this->calculateWorkingMinutes($schedule);
        $bookedMinutes = $this->getBookedMinutes($vetId, $date);
        $remainingMinutes = $totalMinutes - $bookedMinutes;

        return max(0, intdiv($remainingMinutes, $serviceDuration));
    }

    /**
     * Calculate queue number and estimated time for a new appointment.
     */
    public function calculateQueuePosition(int $vetId, Carbon $date): array
    {
        // Get queue number (count of existing appointments + 1)
        $existingCount = Appointment::where('vet_id', $vetId)
            ->whereDate('appointment_date', $date)
            ->whereNotIn('status', ['cancelled'])
            ->count();

        $queueNumber = $existingCount + 1;

        // Get vet's schedule for this day
        $schedule = VetSchedule::where('vet_id', $vetId)
            ->where('day_of_week', $date->dayOfWeek)
            ->first();

        // Calculate estimated start time
        $startTime = Carbon::parse($date->toDateString() . ' ' . $schedule->start_time->format('H:i:s'));

        // Sum all previous appointments' durations
        $previousMinutes = $this->getBookedMinutes($vetId, $date);

        $estimatedStartTime = $startTime->copy()->addMinutes($previousMinutes);

        return [
            'queue_number' => $queueNumber,
            'estimated_start_time' => $estimatedStartTime,
        ];
    }

    /**
     * Calculate fees for an appointment.
     */
    public function calculateFees(int $serviceTypeId): array
    {
        $serviceType = ServiceType::findOrFail($serviceTypeId);
        $channelingFee = SystemSetting::getChannelingFee();

        $consultationFee = $serviceType->fee;
        $totalAmount = $consultationFee + $channelingFee;

        return [
            'consultation_fee' => $consultationFee,
            'channeling_fee' => $channelingFee,
            'total_amount' => $totalAmount,
        ];
    }

    /**
     * Create a new appointment.
     */
    public function createAppointment(array $data): Appointment
    {
        $date = Carbon::parse($data['appointment_date']);

        // Calculate queue position
        $queueData = $this->calculateQueuePosition($data['vet_id'], $date);

        // Calculate fees
        $fees = $this->calculateFees($data['service_type_id']);

        // Create appointment
        return Appointment::create([
            'appointment_number' => Appointment::generateAppointmentNumber(),
            'customer_id' => $data['customer_id'],
            'vet_id' => $data['vet_id'],
            'pet_id' => $data['pet_id'],
            'service_type_id' => $data['service_type_id'],
            'appointment_date' => $date,
            'queue_number' => $queueData['queue_number'],
            'estimated_start_time' => $queueData['estimated_start_time'],
            'consultation_fee' => $fees['consultation_fee'],
            'channeling_fee' => $fees['channeling_fee'],
            'services_total' => 0,
            'medicines_total' => 0,
            'grand_total' => $fees['channeling_fee'], // Initialize with channeling fee
            'total_amount' => $fees['total_amount'],
            'reason_for_visit' => $data['reason_for_visit'] ?? null,
            'status' => 'booked',
            'payment_status' => $data['payment_status'] ?? 'pending',
            'payment_reference' => $data['payment_reference'] ?? null,
        ]);
    }

    /**
     * Check if an appointment can be cancelled by the customer.
     */
    public function canCustomerCancel(Appointment $appointment): bool
    {
        return $appointment->canBeCancelled();
    }

    /**
     * Cancel an appointment.
     */
    public function cancelAppointment(Appointment $appointment, string $reason = null): Appointment
    {
        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
            'refund_status' => 'eligible',
        ]);

        return $appointment->fresh();
    }

    /**
     * Validate that the selected date is still available.
     */
    public function validateDateAvailability(int $vetId, int $serviceTypeId, string $date): bool
    {
        $serviceType = ServiceType::find($serviceTypeId);
        if (!$serviceType) {
            return false;
        }

        $carbonDate = Carbon::parse($date);

        // Check if date is in the future
        if ($carbonDate->isPast()) {
            return false;
        }

        // Check if date is within booking window
        $advanceBookingDays = SystemSetting::getAdvanceBookingDays();
        if ($carbonDate->diffInDays(Carbon::today()) > $advanceBookingDays) {
            return false;
        }

        return $this->hasRemainingCapacity($vetId, $carbonDate, $serviceType->duration_minutes);
    }
}
