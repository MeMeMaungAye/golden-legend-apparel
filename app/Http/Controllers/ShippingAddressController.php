<?php

namespace App\Http\Controllers;

use App\Models\ShippingAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShippingAddressController extends Controller
{
    public function index()
    {
        $addresses = ShippingAddress::where('user_id', Auth::id())->latest()->get();
        return view('user.address', compact('addresses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'string', 'max:50'],
            'city'           => ['required', 'string', 'max:100'],
            'township'       => ['nullable', 'string', 'max:100'],
            'street_address' => ['required', 'string', 'max:500'],
            'postal_code'    => ['nullable', 'string', 'max:30'],
            'is_default'     => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_default')) {
            ShippingAddress::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        ShippingAddress::create([
            'user_id'        => Auth::id(),
            'recipient_name' => $validated['recipient_name'],
            'phone'          => $validated['phone'],
            'city'           => $validated['city'],
            'township'       => $validated['township'] ?? null,
            'street_address' => $validated['street_address'],
            'postal_code'    => $validated['postal_code'] ?? null,
            'is_default'     => $request->boolean('is_default'),
        ]);

        return back()->with('success', 'Shipping Address ကို သိမ်းဆည်းပြီးပါပြီ။');
    }
}