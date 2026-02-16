<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Pet;
use App\Models\ServiceType;
use App\Models\User;
use App\Services\AppointmentBookingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected AppointmentBookingService $bookingService
    ) {}

    /**
     * Step 1: Display services listing page.
     * Public page - no authentication required.
     */
    public function services(Request $request): View
    {
        $query = ServiceType::active()->orderBy('name');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $services = $query->get();

        return view('booking.services', compact('services'));
    }

    /**
     * Step 2: Display vet selection for chosen service.
     * Public page - no authentication required.
     */
    public function vets(Request $request): View|RedirectResponse
    {
        $serviceId = $request->query('service');

        if (!$serviceId) {
            return redirect()->route('booking.services')
                ->with('error', 'Please select a service first.');
        }

        $service = ServiceType::active()->find($serviceId);

        if (!$service) {
            return redirect()->route('booking.services')
                ->with('error', 'Selected service is not available.');
        }

        // Get vets who offer this service
        $vets = $this->bookingService->getVetsForService($serviceId);

        // Store service in session
        session(['booking.service_id' => $serviceId]);

        return view('booking.vets', compact('service', 'vets'));
    }

    /**
     * Step 3: Display date and pet selection.
     * Requires authentication.
     */
    public function schedule(Request $request): View|RedirectResponse
    {
        $vetId = $request->query('vet');
        $serviceId = session('booking.service_id');

        if (!$serviceId) {
            return redirect()->route('booking.services')
                ->with('error', 'Please select a service first.');
        }

        if (!$vetId) {
            return redirect()->route('booking.vets', ['service' => $serviceId])
                ->with('error', 'Please select a veterinarian.');
        }

        $service = ServiceType::active()->find($serviceId);
        $vet = User::where('role', 'vet')
            ->where('is_active', true)
            ->with('veterinarianProfile')
            ->find($vetId);

        if (!$service || !$vet) {
            return redirect()->route('booking.services')
                ->with('error', 'Invalid selection. Please start again.');
        }

        // Get available dates
        $availableDates = $this->bookingService->getAvailableDates($vetId, $serviceId);

        // Get customer's pets
        $pets = Pet::where('owner_id', Auth::id())->get();

        // Store vet in session
        session(['booking.vet_id' => $vetId]);

        return view('booking.schedule', compact('service', 'vet', 'availableDates', 'pets'));
    }

    /**
     * Store schedule selection and show confirmation.
     */
    public function storeSchedule(Request $request): RedirectResponse
    {
        $request->validate([
            'appointment_date' => 'required|date|after:today',
            'pet_id' => 'required|exists:pets,id',
            'reason_for_visit' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();

        // Verify pet belongs to customer
        $pet = Pet::where('id', $request->pet_id)
            ->where('owner_id', $user->id)
            ->first();

        if (!$pet) {
            return back()->withErrors(['pet_id' => 'Invalid pet selected.'])->withInput();
        }

        // Store in session
        session([
            'booking.appointment_date' => $request->appointment_date,
            'booking.pet_id' => $request->pet_id,
            'booking.reason_for_visit' => $request->reason_for_visit,
        ]);

        return redirect()->route('booking.confirm');
    }

    /**
     * Step 4: Display booking confirmation page.
     */
    public function confirm(): View|RedirectResponse
    {
        $booking = session('booking');

        // Validate all required data is in session
        if (!isset($booking['service_id'], $booking['vet_id'], $booking['appointment_date'], $booking['pet_id'])) {
            return redirect()->route('booking.services')
                ->with('error', 'Please complete all booking steps.');
        }

        $service = ServiceType::active()->find($booking['service_id']);
        $vet = User::with('veterinarianProfile')->find($booking['vet_id']);
        $pet = Pet::find($booking['pet_id']);
        $date = Carbon::parse($booking['appointment_date']);

        if (!$service || !$vet || !$pet) {
            session()->forget('booking');
            return redirect()->route('booking.services')
                ->with('error', 'Invalid selection. Please start again.');
        }

        // Calculate fees
        $fees = $this->bookingService->calculateFees($booking['service_id']);

        // Calculate queue position
        $queueData = $this->bookingService->calculateQueuePosition($booking['vet_id'], $date);

        return view('booking.confirm', compact('service', 'vet', 'pet', 'date', 'fees', 'queueData', 'booking'));
    }

    /**
     * Store the appointment.
     */
    public function store(Request $request): RedirectResponse
    {
        $booking = session('booking');

        // Validate all required data is in session
        if (!isset($booking['service_id'], $booking['vet_id'], $booking['appointment_date'], $booking['pet_id'])) {
            return redirect()->route('booking.services')
                ->with('error', 'Please complete all booking steps.');
        }

        $user = Auth::user();

        // Verify pet belongs to customer
        $pet = Pet::where('id', $booking['pet_id'])
            ->where('owner_id', $user->id)
            ->first();

        if (!$pet) {
            return redirect()->route('booking.services')
                ->with('error', 'Invalid pet selection.');
        }

        // Verify vet offers this service
        $vet = User::where('id', $booking['vet_id'])
            ->where('role', 'vet')
            ->where('is_active', true)
            ->whereHas('vetServices', function ($query) use ($booking) {
                $query->where('service_type_id', $booking['service_id'])
                    ->where('is_active', true);
            })
            ->first();

        if (!$vet) {
            return redirect()->route('booking.services')
                ->with('error', 'Selected veterinarian does not offer this service.');
        }

        // Validate date availability
        if (!$this->bookingService->validateDateAvailability(
            $booking['vet_id'],
            $booking['service_id'],
            $booking['appointment_date']
        )) {
            return back()->withErrors(['error' => 'Selected date is no longer available. Please choose another date.']);
        }

        try {
            DB::beginTransaction();

            $appointment = $this->bookingService->createAppointment([
                'customer_id' => $user->id,
                'pet_id' => $booking['pet_id'],
                'service_type_id' => $booking['service_id'],
                'vet_id' => $booking['vet_id'],
                'appointment_date' => $booking['appointment_date'],
                'reason_for_visit' => $booking['reason_for_visit'] ?? null,
                'payment_status' => 'pending',
            ]);

            DB::commit();

            // Clear booking session
            session()->forget('booking');

            return redirect()
                ->route('booking.success', $appointment)
                ->with('success', 'Appointment booked successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Appointment booking failed: ' . $e->getMessage());

            return back()
                ->withErrors(['error' => 'Failed to book appointment. Please try again.']);
        }
    }

    /**
     * Display booking success page.
     */
    public function success(Appointment $appointment): View|RedirectResponse
    {
        $user = Auth::user();

        // Ensure appointment belongs to customer
        if ($appointment->customer_id !== $user->id) {
            abort(403);
        }

        $appointment->load(['pet', 'vet.veterinarianProfile', 'serviceType']);

        return view('booking.success', compact('appointment'));
    }

    /**
     * Get available dates for selected vet and service (AJAX).
     */
    public function getAvailableDates(Request $request): JsonResponse
    {
        $request->validate([
            'vet_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:service_types,id',
        ]);

        $availableDates = $this->bookingService->getAvailableDates(
            (int)$request->vet_id,
            (int)$request->service_id
        );

        return response()->json(['dates' => $availableDates]);
    }
}
