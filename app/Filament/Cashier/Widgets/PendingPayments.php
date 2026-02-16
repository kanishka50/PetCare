<?php

namespace App\Filament\Cashier\Widgets;

use App\Models\Appointment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PendingPayments extends BaseWidget
{
    protected function getStats(): array
    {
        // Pending payments
        $pendingCount = Appointment::where('status', Appointment::STATUS_CONSULTED)->count();
        $pendingTotal = Appointment::where('status', Appointment::STATUS_CONSULTED)->sum('grand_total');

        // Today's collections
        $todayCollected = Appointment::where('status', Appointment::STATUS_COMPLETED)
            ->where('payment_status', 'paid')
            ->whereDate('paid_at', now()->toDateString())
            ->sum('grand_total');
        $todayCount = Appointment::where('status', Appointment::STATUS_COMPLETED)
            ->where('payment_status', 'paid')
            ->whereDate('paid_at', now()->toDateString())
            ->count();

        // Payment method breakdown for today
        $cashTotal = Appointment::where('status', Appointment::STATUS_COMPLETED)
            ->where('payment_status', 'paid')
            ->where('payment_method', 'cash')
            ->whereDate('paid_at', now()->toDateString())
            ->sum('grand_total');

        $cardTotal = Appointment::where('status', Appointment::STATUS_COMPLETED)
            ->where('payment_status', 'paid')
            ->where('payment_method', 'card_pos')
            ->whereDate('paid_at', now()->toDateString())
            ->sum('grand_total');

        $transferTotal = Appointment::where('status', Appointment::STATUS_COMPLETED)
            ->where('payment_status', 'paid')
            ->where('payment_method', 'bank_transfer')
            ->whereDate('paid_at', now()->toDateString())
            ->sum('grand_total');

        return [
            Stat::make('Pending Payments', $pendingCount)
                ->description('Rs. ' . number_format($pendingTotal, 2) . ' to collect')
                ->color('warning')
                ->icon('heroicon-o-clock'),

            Stat::make('Collected Today', 'Rs. ' . number_format($todayCollected, 2))
                ->description($todayCount . ' payments')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('Cash', 'Rs. ' . number_format($cashTotal, 2))
                ->description('Cash payments today')
                ->color('success')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Card (POS)', 'Rs. ' . number_format($cardTotal, 2))
                ->description('Card payments today')
                ->color('info')
                ->icon('heroicon-o-credit-card'),

            Stat::make('Bank Transfer', 'Rs. ' . number_format($transferTotal, 2))
                ->description('Transfer payments today')
                ->color('warning')
                ->icon('heroicon-o-building-library'),
        ];
    }
}
