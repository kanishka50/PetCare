<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PetController extends Controller
{
    /**
     * Display a listing of customer's pets.
     */
    public function index(): View
    {
        $pets = Pet::where('owner_id', Auth::id())
            ->withCount('appointments')
            ->orderBy('name')
            ->get();

        return view('customer.pets.index', compact('pets'));
    }

    /**
     * Show the form for creating a new pet.
     */
    public function create(): View
    {
        return view('customer.pets.create');
    }

    /**
     * Store a newly created pet.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:100',
            'breed' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'gender' => 'required|in:male,female,unknown',
            'weight' => 'nullable|numeric|min:0|max:999.99',
            'color' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'microchip_number' => 'nullable|string|max:50',
            'special_notes' => 'nullable|string|max:1000',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('pets', 'public');
        }

        $validated['owner_id'] = Auth::id();

        Pet::create($validated);

        // Check if redirecting back to booking
        if ($request->has('redirect_to_booking')) {
            return redirect()
                ->route('shop.appointments.book')
                ->with('success', 'Pet registered successfully! You can now book an appointment.');
        }

        return redirect()
            ->route('customer.pets.index')
            ->with('success', 'Pet registered successfully!');
    }

    /**
     * Show the form for editing the specified pet.
     */
    public function edit(Pet $pet): View
    {
        // Ensure pet belongs to current user
        if ($pet->owner_id !== Auth::id()) {
            abort(403);
        }

        return view('customer.pets.edit', compact('pet'));
    }

    /**
     * Update the specified pet.
     */
    public function update(Request $request, Pet $pet): RedirectResponse
    {
        // Ensure pet belongs to current user
        if ($pet->owner_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:100',
            'breed' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'gender' => 'required|in:male,female,unknown',
            'weight' => 'nullable|numeric|min:0|max:999.99',
            'color' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'microchip_number' => 'nullable|string|max:50',
            'special_notes' => 'nullable|string|max:1000',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($pet->photo) {
                Storage::disk('public')->delete($pet->photo);
            }
            $validated['photo'] = $request->file('photo')->store('pets', 'public');
        }

        $pet->update($validated);

        return redirect()
            ->route('customer.pets.index')
            ->with('success', 'Pet updated successfully!');
    }

    /**
     * Remove the specified pet.
     */
    public function destroy(Pet $pet): RedirectResponse
    {
        // Ensure pet belongs to current user
        if ($pet->owner_id !== Auth::id()) {
            abort(403);
        }

        // Check if pet has any appointments at all
        $appointmentCount = $pet->appointments()->count();
        if ($appointmentCount > 0) {
            return back()->with('error', "Cannot delete {$pet->name}. This pet has {$appointmentCount} appointment record(s) in the system.");
        }

        // Check if pet has any prescriptions
        $prescriptionCount = $pet->prescriptions()->count();
        if ($prescriptionCount > 0) {
            return back()->with('error', "Cannot delete {$pet->name}. This pet has {$prescriptionCount} prescription record(s) in the system.");
        }

        // Check if pet has any vaccinations
        $vaccinationCount = $pet->vaccinations()->count();
        if ($vaccinationCount > 0) {
            return back()->with('error', "Cannot delete {$pet->name}. This pet has {$vaccinationCount} vaccination record(s) in the system.");
        }

        // Delete photo if exists
        if ($pet->photo) {
            Storage::disk('public')->delete($pet->photo);
        }

        $petName = $pet->name;
        $pet->delete();

        return redirect()
            ->route('customer.pets.index')
            ->with('success', "{$petName} has been removed successfully.");
    }
}
