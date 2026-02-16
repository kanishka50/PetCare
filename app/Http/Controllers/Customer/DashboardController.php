<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the customer dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();

        // Get recent orders
        $recentOrders = Order::where('customer_id', $user->id)
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        // Get upcoming appointments
        $upcomingAppointments = Appointment::where('customer_id', $user->id)
            ->with(['vet', 'pet', 'serviceType'])
            ->whereDate('appointment_date', '>=', today())
            ->where('status', Appointment::STATUS_BOOKED)
            ->orderBy('appointment_date')
            ->orderBy('estimated_start_time')
            ->take(3)
            ->get();

        // Get pets
        $pets = Pet::where('owner_id', $user->id)
            ->take(4)
            ->get();

        // Get saved addresses
        $addresses = CustomerAddress::where('customer_id', $user->id)
            ->orderBy('is_default', 'desc')
            ->take(3)
            ->get();

        // Get stats
        $stats = [
            'total_orders' => Order::where('customer_id', $user->id)->count(),
            'pending_orders' => Order::where('customer_id', $user->id)->whereIn('status', ['pending', 'processing'])->count(),
            'total_pets' => Pet::where('owner_id', $user->id)->count(),
            'upcoming_appointments' => Appointment::where('customer_id', $user->id)
                ->whereDate('appointment_date', '>=', today())
                ->where('status', Appointment::STATUS_BOOKED)
                ->count(),
            'saved_addresses' => CustomerAddress::where('customer_id', $user->id)->count(),
        ];

        return view('customer.dashboard', compact('recentOrders', 'upcomingAppointments', 'pets', 'addresses', 'stats'));
    }
}
