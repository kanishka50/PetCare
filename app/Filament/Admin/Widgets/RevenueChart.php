<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Appointment;
use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Revenue (Last 7 Days)';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);

            $orderRevenue = Order::whereDate('created_at', $date)
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            $appointmentRevenue = Appointment::whereDate('appointment_date', $date)
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            return [
                'date' => $date->format('M d'),
                'orders' => $orderRevenue,
                'appointments' => $appointmentRevenue,
            ];
        });

        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $data->pluck('orders')->toArray(),
                    'backgroundColor' => '#10b981',
                    'borderColor' => '#10b981',
                ],
                [
                    'label' => 'Appointments',
                    'data' => $data->pluck('appointments')->toArray(),
                    'backgroundColor' => '#3b82f6',
                    'borderColor' => '#3b82f6',
                ],
            ],
            'labels' => $data->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
