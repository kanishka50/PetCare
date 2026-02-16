<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Count products with low stock variants
        $lowStockProducts = Product::whereHas('variants', function ($query) {
            $query->whereColumn('stock_quantity', '<=', 'reorder_level')
                  ->where('is_active', true);
        })->count();

        // Count medicines with low stock variants
        $lowStockMedicines = Medicine::whereHas('variants', function ($query) {
            $query->whereColumn('stock_quantity', '<=', 'reorder_level')
                  ->where('is_active', true);
        })->count();

        return [
            Stat::make('Total Customers', User::where('role', 'customer')->count())
                ->description('Registered customers')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Total Orders', Order::count())
                ->description('All time orders')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('success'),

            Stat::make('Today\'s Appointments', Appointment::whereDate('appointment_date', today())->count())
                ->description('Scheduled for today')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),

            Stat::make('Low Stock Items', $lowStockProducts + $lowStockMedicines)
                ->description($lowStockProducts . ' products, ' . $lowStockMedicines . ' medicines')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
