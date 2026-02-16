<?php

namespace App\Filament\Vet\Widgets;

use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\VetReview;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $vetId = Auth::id();

        $todayAppointments = Appointment::where('vet_id', $vetId)
            ->whereDate('appointment_date', today())
            ->count();

        $pendingAppointments = Appointment::where('vet_id', $vetId)
            ->whereDate('appointment_date', today())
            ->where('status', Appointment::STATUS_BOOKED)
            ->count();

        $totalPrescriptions = Prescription::whereHas('appointment', function ($query) use ($vetId) {
            $query->where('vet_id', $vetId);
        })->count();

        $averageRating = VetReview::where('vet_id', $vetId)
            ->where('is_reported', false)
            ->avg('rating');

        return [
            Stat::make('Today\'s Appointments', $todayAppointments)
                ->description('Scheduled for today')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'),

            Stat::make('Pending', $pendingAppointments)
                ->description('Awaiting consultation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Total Prescriptions', $totalPrescriptions)
                ->description('Issued prescriptions')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),

            Stat::make('Average Rating', $averageRating ? number_format($averageRating, 1) . ' ★' : 'N/A')
                ->description('From patient reviews')
                ->descriptionIcon('heroicon-m-star')
                ->color('info'),
        ];
    }
}
