<?php

namespace App\Filament\Pharmacy\Widgets;

use App\Models\Prescription;
use App\Models\MedicineVariant;
use App\Models\PrescriptionItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PharmacyStats extends BaseWidget
{
    protected function getStats(): array
    {
        $pendingCount = Prescription::whereIn('status', [
            Prescription::STATUS_ISSUED,
            Prescription::STATUS_PARTIALLY_DISPENSED,
        ])->where('valid_until', '>=', now()->toDateString())->count();

        $dispensedToday = Prescription::where('status', Prescription::STATUS_DISPENSED)
            ->whereDate('updated_at', now()->toDateString())
            ->count();

        // Low stock (stock <= reorder level but > 0)
        $lowStockCount = MedicineVariant::where('is_active', true)
            ->whereRaw('stock_quantity <= reorder_level')
            ->where('stock_quantity', '>', 0)
            ->count();

        // Out of stock (stock <= 0)
        $outOfStockCount = MedicineVariant::where('is_active', true)
            ->where('stock_quantity', '<=', 0)
            ->count();

        // Count items dispensed today
        $itemsDispensedToday = PrescriptionItem::where('is_dispensed', true)
            ->whereDate('dispensed_at', now()->toDateString())
            ->count();

        return [
            Stat::make('Pending Prescriptions', $pendingCount)
                ->description('Ready for dispensing')
                ->color('warning')
                ->icon('heroicon-o-clipboard-document-list'),

            Stat::make('Dispensed Today', $dispensedToday)
                ->description('Prescriptions completed')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('Items Dispensed Today', $itemsDispensedToday)
                ->description('Medicine items given out')
                ->color('info')
                ->icon('heroicon-o-cube'),

            Stat::make('Low Stock', $lowStockCount)
                ->description('Need reordering')
                ->color($lowStockCount > 0 ? 'warning' : 'success')
                ->icon('heroicon-o-exclamation-triangle'),

            Stat::make('Out of Stock', $outOfStockCount)
                ->description('No stock available')
                ->color($outOfStockCount > 0 ? 'danger' : 'success')
                ->icon('heroicon-o-x-circle'),
        ];
    }
}
