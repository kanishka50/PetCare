<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AddressController extends Controller
{
    /**
     * Sri Lankan districts for dropdown.
     */
    public static array $districts = [
        'Colombo', 'Gampaha', 'Kalutara', 'Kandy', 'Matale', 'Nuwara Eliya',
        'Galle', 'Matara', 'Hambantota', 'Jaffna', 'Kilinochchi', 'Mannar',
        'Mullaitivu', 'Vavuniya', 'Trincomalee', 'Batticaloa', 'Ampara',
        'Kurunegala', 'Puttalam', 'Anuradhapura', 'Polonnaruwa', 'Badulla',
        'Monaragala', 'Ratnapura', 'Kegalle'
    ];

    /**
     * Display all addresses.
     */
    public function index(): View
    {
        $addresses = CustomerAddress::where('customer_id', Auth::id())
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.addresses.index', compact('addresses'));
    }

    /**
     * Show form to create new address.
     */
    public function create(): View
    {
        $districts = self::$districts;
        return view('customer.addresses.create', compact('districts'));
    }

    /**
     * Store a new address.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'is_default' => 'boolean',
        ]);

        $validated['customer_id'] = Auth::id();
        $validated['is_default'] = $request->boolean('is_default');

        // If this is the first address, make it default
        $existingCount = CustomerAddress::where('customer_id', Auth::id())->count();
        if ($existingCount === 0) {
            $validated['is_default'] = true;
        }

        $address = CustomerAddress::create($validated);

        // If set as default, unset others
        if ($address->is_default) {
            CustomerAddress::where('customer_id', Auth::id())
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Address added successfully.');
    }

    /**
     * Show form to edit address.
     */
    public function edit(CustomerAddress $address): View|RedirectResponse
    {
        // Ensure address belongs to current user
        if ($address->customer_id !== Auth::id()) {
            abort(403);
        }

        $districts = self::$districts;
        return view('customer.addresses.edit', compact('address', 'districts'));
    }

    /**
     * Update an address.
     */
    public function update(Request $request, CustomerAddress $address): RedirectResponse
    {
        // Ensure address belongs to current user
        if ($address->customer_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'is_default' => 'boolean',
        ]);

        $validated['is_default'] = $request->boolean('is_default');

        $address->update($validated);

        // If set as default, unset others
        if ($address->is_default) {
            CustomerAddress::where('customer_id', Auth::id())
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Address updated successfully.');
    }

    /**
     * Delete an address.
     */
    public function destroy(CustomerAddress $address): RedirectResponse
    {
        // Ensure address belongs to current user
        if ($address->customer_id !== Auth::id()) {
            abort(403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        // If deleted address was default, make another one default
        if ($wasDefault) {
            $newDefault = CustomerAddress::where('customer_id', Auth::id())->first();
            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Address deleted successfully.');
    }

    /**
     * Set an address as default.
     */
    public function setDefault(CustomerAddress $address): RedirectResponse
    {
        // Ensure address belongs to current user
        if ($address->customer_id !== Auth::id()) {
            abort(403);
        }

        $address->setAsDefault();

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Default address updated.');
    }
}
