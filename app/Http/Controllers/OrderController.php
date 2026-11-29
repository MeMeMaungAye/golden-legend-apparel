<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\ShippingAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create()
    {
        return view('frontend.order-now');
    }

    public function checkout()
    {
        $addresses = ShippingAddress::where('user_id', Auth::id())->latest()->get();
        return view('user.checkout', compact('addresses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name'   => ['required', 'string', 'max:255'],
            'phone'            => ['required', 'string', 'max:50'],
            'delivery_address' => ['nullable', 'string', 'max:500'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
            'size_qty'         => ['nullable', 'string', 'max:255'],
            'payment_method'   => ['nullable', 'string', 'max:150'],
            'total_amount'     => ['nullable', 'numeric', 'min:0'],
            'note'             => ['nullable', 'string', 'max:500'],
            'payment_slip'     => ['nullable', 'image', 'max:4096'],
            'slip_image'       => ['nullable', 'image', 'max:4096'],
        ]);

        $orderNumber = 'GLA-ORD-' . strtoupper(uniqid());
        $address = $validated['delivery_address'] ?? ($validated['shipping_address'] ?? null);
        $amount = $validated['total_amount'] ?? 0;

        $slipPath = null;
        if ($request->hasFile('payment_slip')) {
            $slipPath = $request->file('payment_slip')->store('payment_slips', 'public');
        } elseif ($request->hasFile('slip_image')) {
            $slipPath = $request->file('slip_image')->store('payment_slips', 'public');
        }

        $rawOrderData = [
            'user_id'          => Auth::id(),
            'order_number'     => $orderNumber,
            'recipient_name'   => $validated['recipient_name'],
            'phone'            => $validated['phone'],
            'shipping_address' => $address,
            'payment_method'   => $validated['payment_method'] ?? null,
            'total_amount'     => $amount,
            'status'           => 'Pending',
            'note'             => $validated['note'] ?? ($validated['size_qty'] ?? null),
        ];

        $orderData = [];
        foreach ($rawOrderData as $column => $value) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('orders', $column)) {
                $orderData[$column] = $value;
            }
        }

        $order = Order::create($orderData);

        if (!empty($validated['payment_method']) || !empty($validated['total_amount']) || $slipPath) {
            $rawPaymentData = [
                'order_id'       => $order->id,
                'user_id'        => Auth::id(),
                'payment_method' => $validated['payment_method'] ?? 'Other',
                'amount'         => $amount,
                'slip_image'     => $slipPath,
                'status'         => $slipPath ? 'Slip Uploaded' : 'Pending',
            ];

            $paymentData = [];
            foreach ($rawPaymentData as $column => $value) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('payments', $column)) {
                    $paymentData[$column] = $value;
                }
            }

            if (!empty($paymentData)) {
                Payment::create($paymentData);
            }
        }

        return back()->with('success', 'Order #' . $orderNumber . ' တင်ပြီးပါပြီ။');
    }
}