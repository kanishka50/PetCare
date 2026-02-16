<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\VetReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VetReviewController extends Controller
{
    /**
     * Display a listing of the customer's vet reviews.
     */
    public function index()
    {
        $reviews = VetReview::where('customer_id', Auth::id())
            ->with(['vet', 'appointment'])
            ->latest()
            ->paginate(10);

        return view('customer.vet-reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new vet review.
     */
    public function create(Request $request)
    {
        $appointmentId = $request->query('appointment_id');

        if (!$appointmentId) {
            return redirect()->route('customer.appointments.index')
                ->with('error', 'Invalid review request.');
        }

        // Get the appointment and verify ownership
        $appointment = Appointment::where('id', $appointmentId)
            ->where('customer_id', Auth::id())
            ->where('status', 'completed')
            ->with(['vet', 'pet', 'services.serviceType'])
            ->first();

        if (!$appointment) {
            return redirect()->route('customer.appointments.index')
                ->with('error', 'You can only review vets from completed appointments.');
        }

        // Check if already reviewed
        $existingReview = VetReview::where('customer_id', Auth::id())
            ->where('vet_id', $appointment->vet_id)
            ->where('appointment_id', $appointmentId)
            ->first();

        if ($existingReview) {
            return redirect()->route('customer.vet-reviews.edit', $existingReview)
                ->with('info', 'You have already reviewed this vet. You can edit your review below.');
        }

        return view('customer.vet-reviews.create', compact('appointment'));
    }

    /**
     * Store a newly created vet review.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Verify appointment ownership and status
        $appointment = Appointment::where('id', $validated['appointment_id'])
            ->where('customer_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();

        // Check for existing review
        $existingReview = VetReview::where('customer_id', Auth::id())
            ->where('vet_id', $appointment->vet_id)
            ->where('appointment_id', $validated['appointment_id'])
            ->first();

        if ($existingReview) {
            return redirect()->route('customer.appointments.show', $appointment)
                ->with('error', 'You have already reviewed this vet.');
        }

        // Create the review
        VetReview::create([
            'customer_id' => Auth::id(),
            'vet_id' => $appointment->vet_id,
            'appointment_id' => $validated['appointment_id'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('customer.appointments.show', $appointment)
            ->with('success', 'Thank you for your review!');
    }

    /**
     * Show the form for editing a vet review.
     */
    public function edit(VetReview $vetReview)
    {
        // Verify ownership
        if ($vetReview->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if still editable (7 days)
        if (!$vetReview->canBeEdited()) {
            return redirect()->route('customer.vet-reviews.index')
                ->with('error', 'Reviews can only be edited within 7 days of submission.');
        }

        $vetReview->load(['vet', 'appointment.pet', 'appointment.services.serviceType']);

        return view('customer.vet-reviews.edit', compact('vetReview'));
    }

    /**
     * Update the vet review.
     */
    public function update(Request $request, VetReview $vetReview)
    {
        // Verify ownership
        if ($vetReview->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if still editable
        if (!$vetReview->canBeEdited()) {
            return redirect()->route('customer.vet-reviews.index')
                ->with('error', 'Reviews can only be edited within 7 days of submission.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $vetReview->update($validated);

        return redirect()->route('customer.vet-reviews.index')
            ->with('success', 'Your review has been updated.');
    }

    /**
     * Delete a vet review.
     */
    public function destroy(VetReview $vetReview)
    {
        // Verify ownership
        if ($vetReview->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if still editable (can only delete within 7 days)
        if (!$vetReview->canBeEdited()) {
            return redirect()->route('customer.vet-reviews.index')
                ->with('error', 'Reviews can only be deleted within 7 days of submission.');
        }

        $vetReview->delete();

        return redirect()->route('customer.vet-reviews.index')
            ->with('success', 'Your review has been deleted.');
    }
}
