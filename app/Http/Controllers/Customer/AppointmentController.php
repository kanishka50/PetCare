<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\AppointmentBookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentBookingService $bookingService
    ) {}

    /**
     * Display a listing of customer's appointments.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Appointment::where('customer_id', $user->id)
            ->with(['vet.veterinarianProfile', 'pet', 'serviceType']);

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'upcoming') {
                $query->whereIn('status', [Appointment::STATUS_BOOKED, Appointment::STATUS_CONSULTED])
                    ->whereDate('appointment_date', '>=', today());
            } elseif ($request->status === 'past') {
                $query->where(function ($q) {
                    $q->whereIn('status', [Appointment::STATUS_COMPLETED, Appointment::STATUS_CANCELLED])
                        ->orWhere(function ($q2) {
                            $q2->whereIn('status', [Appointment::STATUS_BOOKED, Appointment::STATUS_CONSULTED])
                                ->whereDate('appointment_date', '<', today());
                        });
                });
            } else {
                $query->where('status', $request->status);
            }
        }

        $appointments = $query->orderByDesc('appointment_date')
            ->orderByDesc('estimated_start_time')
            ->paginate(10)
            ->withQueryString();

        return view('customer.appointments.index', compact('appointments'));
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment): View
    {
        $user = Auth::user();

        // Ensure appointment belongs to customer
        if ($appointment->customer_id !== $user->id) {
            abort(403);
        }

        $appointment->load(['vet.veterinarianProfile', 'pet.vaccinations', 'serviceType', 'prescriptions.items', 'services', 'vaccinations', 'review']);

        return view('customer.appointments.show', compact('appointment'));
    }

    /**
     * Show cancel confirmation.
     */
    public function cancelForm(Appointment $appointment): View
    {
        $user = Auth::user();

        // Ensure appointment belongs to customer
        if ($appointment->customer_id !== $user->id) {
            abort(403);
        }

        // Check if can be cancelled
        if (!$this->bookingService->canCustomerCancel($appointment)) {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        $appointment->load(['vet.veterinarianProfile', 'pet', 'serviceType']);

        return view('customer.appointments.cancel', compact('appointment'));
    }

    /**
     * Cancel the appointment.
     */
    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $user = Auth::user();

        // Ensure appointment belongs to customer
        if ($appointment->customer_id !== $user->id) {
            abort(403);
        }

        // Check if can be cancelled
        if (!$this->bookingService->canCustomerCancel($appointment)) {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        $this->bookingService->cancelAppointment($appointment, $request->cancellation_reason);

        return redirect()
            ->route('customer.appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }
}
