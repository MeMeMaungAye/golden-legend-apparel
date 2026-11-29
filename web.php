<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShippingAddressController;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ShippingAddress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Home & Frontend Pages
Route::get('/', [ProductController::class, 'index'])->name('home');
// Route::get('/home-1', [ProductController::class, 'homeV1'])->name('home.v1');
// Route::get('/home-2', [ProductController::class, 'homeV2'])->name('home.v2');
// Route::get('/home-3', [ProductController::class, 'homeV3'])->name('home.v3');

Route::get('/shop', [ProductController::class, 'shop'])->name('shop');
Route::get('/product-detail', function () {
    return view('frontend.shop');
})->name('shop-detail');

Route::get('/features', [ProductController::class, 'features'])->name('features');

Route::get('/about', function () {
    return view('frontend.about');
})->name('about');

Route::get('/contact', function () {
    return view('frontend.contact');
})->name('contact');

// Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog-detail', [BlogController::class, 'detail'])->name('blog-detail');

// Order Route
Route::get('/order-now', [OrderController::class, 'create'])->name('order.now');
Route::post('/order-now', [OrderController::class, 'store'])->name('order.now.store');

// Login & Register Routes
Route::get('/login', [AuthController::class, 'showUserLogin'])->name('login');
Route::post('/login', [AuthController::class, 'userLogin'])->name('login.submit');

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            if (request()->user()?->role !== 'admin') {
                return redirect()->route('login')->withErrors(['email' => 'Admin access required.']);
            }

            $totalOrders = 0;
            $pendingSlipCount = 0;
            $readyToShipCount = 0;
            $deliveredCount = 0;
            $cancelledCount = 0;
            $totalRevenue = 0;
            $recentActivities = collect();

            if (Schema::hasTable('orders')) {
                $totalOrders = Order::count();

                if (Schema::hasColumn('orders', 'status')) {
                    $pendingSlipCount = Order::whereIn('status', ['Pending', 'pending', 'pending_payment'])->count();
                    $readyToShipCount = Order::whereIn('status', ['Ready to Ship', 'ready_to_ship', 'Processing', 'processing'])->count();
                    $deliveredCount   = Order::whereIn('status', ['Delivered', 'delivered', 'Completed', 'completed'])->count();
                    $cancelledCount   = Order::whereIn('status', ['Cancelled', 'cancelled'])->count();
                }

                if (Schema::hasColumn('orders', 'total_amount')) {
                    $totalRevenue = (float) Order::sum('total_amount');
                }

                foreach (Order::latest()->take(2)->get() as $ord) {
                    $recentActivities->push([
                        'label' => $ord->order_number ?? ('Order #' . $ord->id),
                        'tag'   => $ord->payment_method ?? ($ord->status ?? 'Pending'),
                    ]);
                }
            }

            if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'status')) {
                $payPending = Payment::whereIn('status', ['Pending', 'pending'])->count();
                if ($payPending > 0) {
                    $pendingSlipCount = max($pendingSlipCount, $payPending);
                }
            }

            $totalProducts   = Schema::hasTable('products') ? Product::count() : 0;
            $totalCategories = Schema::hasTable('categories') ? \App\Models\Category::count() : 0;
            $totalBrands     = Schema::hasTable('brands') ? \App\Models\Brand::count() : 0;
            $totalMembers    = Schema::hasTable('users') ? User::count() : 0;

            if (Schema::hasTable('users')) {
                $lastUser = User::latest()->first();
                if ($lastUser) {
                    $recentActivities->push([
                        'label' => $lastUser->name ?? 'New Member Signup',
                        'tag'   => 'Member',
                    ]);
                }
            }

            $totalUnits = 0;
            $lowStockCount = 0;
            if (Schema::hasTable('product_variants') && Schema::hasColumn('product_variants', 'stock')) {
                $totalUnits    = (int) ProductVariant::sum('stock');
                $lowStockCount = ProductVariant::where('stock', '<=', 5)->count();
            } elseif (Schema::hasTable('products') && Schema::hasColumn('products', 'stock')) {
                $totalUnits    = (int) Product::sum('stock');
                $lowStockCount = Product::where('stock', '<=', 5)->count();
            }

            $categoryBreakdown = [];
            if (Schema::hasTable('categories')) {
                $cats = \App\Models\Category::take(3)->get();
                $catTotal = max(1, $cats->count());
                foreach ($cats as $c) {
                    $categoryBreakdown[] = [
                        'name'    => $c->name ?? 'Category',
                        'percent' => round(100 / $catTotal),
                    ];
                }
            }

            return view('admin.dashboard', compact(
                'totalOrders',
                'pendingSlipCount',
                'readyToShipCount',
                'deliveredCount',
                'cancelledCount',
                'totalRevenue',
                'recentActivities',
                'totalProducts',
                'totalCategories',
                'totalBrands',
                'totalMembers',
                'totalUnits',
                'lowStockCount',
                'categoryBreakdown'
            ));
        })->name('admin.dashboard');

        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::post('/brands', [BrandController::class, 'store'])->name('admin.brands.store');

        Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');

        Route::get('/inventory', function () {
            $products = Product::latest()->get();
            $variants = ProductVariant::latest()->get();
            return view('admin.inventory.index', compact('products', 'variants'));
        })->name('admin.inventory.index');

        Route::post('/inventory', function (Request $request) {
            $validated = $request->validate([
                'product_id'  => ['nullable', 'integer'],
                'variant_id'  => ['nullable', 'integer'],
                'stock'       => ['nullable', 'integer', 'min:0'],
                'total_stock' => ['nullable', 'integer', 'min:0'],
                'variants'    => ['nullable', 'array'],
            ]);

            $stockValue = $validated['stock'] ?? $validated['total_stock'] ?? 0;

            if (!empty($validated['variant_id'])) {
                ProductVariant::where('id', $validated['variant_id'])->update([
                    'stock' => $stockValue,
                ]);
            } elseif (!empty($validated['product_id'])) {
                Product::where('id', $validated['product_id'])->update([
                    'stock' => $stockValue,
                ]);
            }

            return back()->with('success', 'Stock အရေအတွက် Update လုပ်ပြီးပါပြီ။');
        })->name('admin.inventory.update');

        Route::get('/orders', function () {
            $orders = Schema::hasTable('orders')
                ? Order::latest()->get()
                : collect();

            return view('admin.orders.index', compact('orders'));
        })->name('admin.orders.index');

        Route::post('/orders', function (Request $request) {
            $validated = $request->validate([
                'order_number'     => ['nullable', 'string', 'max:100'],
                'recipient_name'   => ['nullable', 'string', 'max:255'],
                'phone'            => ['nullable', 'string', 'max:50'],
                'order_status'     => ['nullable', 'string', 'max:50'],
                'shipping_address' => ['nullable', 'string', 'max:500'],
                'city'             => ['nullable', 'string', 'max:100'],
                'postal_code'      => ['nullable', 'string', 'max:30'],
                'tracking_id'      => ['nullable', 'string', 'max:100'],
                'delivery_fee'     => ['nullable', 'numeric', 'min:0'],
                'total_amount'     => ['nullable', 'numeric', 'min:0'],
                'payment_method'   => ['nullable', 'string', 'max:100'],
                'transaction_id'   => ['nullable', 'string', 'max:150'],
                'amount_paid'      => ['nullable', 'numeric', 'min:0'],
                'payment_status'   => ['nullable', 'string', 'max:50'],
                'slip_image'       => ['nullable', 'image', 'max:4096'],
            ]);

            $rawOrderNumber = trim($validated['order_number'] ?? '');
            $cleanOrderNumber = ltrim($rawOrderNumber, '#');
            $orderNumber = $cleanOrderNumber !== ''
                ? $cleanOrderNumber
                : 'GLA-ORD-' . strtoupper(uniqid());

            $existingOrder = Order::where('order_number', $orderNumber)
                ->orWhere('order_number', '#' . $orderNumber)
                ->first();

            $resolvedUserId = $existingOrder?->user_id ?? $request->user()?->id;
            $resolvedAmount = $validated['total_amount']
                ?? $validated['amount_paid']
                ?? $existingOrder?->total_amount
                ?? 0;

            $rawOrderData = [
                'user_id'          => $resolvedUserId,
                'recipient_name'   => $validated['recipient_name'] ?? ($existingOrder?->recipient_name ?? 'Walk-in / Customer'),
                'phone'            => $validated['phone'] ?? ($existingOrder?->phone ?? null),
                'shipping_address' => $validated['shipping_address'] ?? ($existingOrder?->shipping_address ?? null),
                'payment_method'   => $validated['payment_method'] ?? ($existingOrder?->payment_method ?? null),
                'total_amount'     => $resolvedAmount,
                'status'           => $validated['order_status'] ?? ($existingOrder?->status ?? 'Pending'),
            ];

            $orderData = [];
            foreach ($rawOrderData as $column => $value) {
                if (Schema::hasColumn('orders', $column)) {
                    $orderData[$column] = $value;
                }
            }

            $order = Order::updateOrCreate(
                ['order_number' => $existingOrder?->order_number ?? $orderNumber],
                $orderData
            );

            $slipPath = null;
            if ($request->hasFile('slip_image')) {
                $slipPath = $request->file('slip_image')->store('payment_slips', 'public');
            }

            if (!empty($validated['payment_method']) || !empty($validated['amount_paid']) || $slipPath) {
                $rawPaymentData = [
                    'order_id'       => $order->id,
                    'user_id'        => $resolvedUserId,
                    'payment_method' => $validated['payment_method'] ?? 'Other',
                    'amount'         => $validated['amount_paid'] ?? $resolvedAmount,
                    'slip_image'     => $slipPath,
                    'status'         => $validated['payment_status'] ?? ($slipPath ? 'Slip Uploaded' : 'Pending'),
                ];

                $paymentData = [];
                foreach ($rawPaymentData as $column => $value) {
                    if (Schema::hasColumn('payments', $column)) {
                        $paymentData[$column] = $value;
                    }
                }

                if (!empty($paymentData)) {
                    Payment::create($paymentData);
                }
            }

            return back()->with('success', 'Order (' . $order->order_number . ') ကို သိမ်းဆည်းပြီးပါပြီ။');
        })->name('admin.orders.update');

        Route::get('/users', function () {
            $users = User::latest()->get();
            return view('admin.users.index', compact('users'));
        })->name('admin.users.index');

        Route::post('/users', function (Request $request) {
            $nameInput = $request->input('name')
                ?? $request->input('customer_name')
                ?? $request->input('full_name');

            $request->merge([
                'name' => $nameInput,
            ]);

            $validated = $request->validate([
                'name'     => ['required', 'string', 'max:255'],
                'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['nullable', 'string', 'min:6'],
                'role'     => ['nullable', 'string', 'max:50'],
                'phone'    => ['nullable', 'string', 'max:50'],
                'status'   => ['nullable', 'string', 'max:50'],
            ]);

            $rawData = [
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make(!empty($validated['password']) ? $validated['password'] : 'Password123!'),
                'role'     => strtolower($validated['role'] ?? 'user'),
                'phone'    => $validated['phone'] ?? null,
                'status'   => $validated['status'] ?? 'Active',
            ];

            $userData = [];
            foreach ($rawData as $column => $value) {
                if (Schema::hasColumn('users', $column)) {
                    $userData[$column] = $value;
                }
            }

            User::create($userData);

            return back()->with('success', 'User အသစ် ထည့်သွင်းပြီးပါပြီ။');
        })->name('admin.users.store');
    });

    // User Routes
    Route::get('/user/dashboard', function (Request $request) {
        $user = $request->user();
        $userId = $user->id;

        $orders = Schema::hasTable('orders')
            ? Order::where('user_id', $userId)->latest()->get()
            : collect();

        $defaultAddress = Schema::hasTable('shipping_addresses')
            ? ShippingAddress::where('user_id', $userId)
                ->orderByDesc('is_default')
                ->latest()
                ->first()
            : null;

        $userOrdersCount      = $orders->count();
        $inDeliveryCount      = $orders->whereIn('status', ['Shipped', 'shipped', 'Ready to Ship', 'ready_to_ship', 'In Delivery', 'in_delivery', 'Processing', 'processing'])->count();
        $deliveredOrdersCount = $orders->whereIn('status', ['Delivered', 'delivered', 'Completed', 'completed'])->count();
        $slipReviewCount      = $orders->whereIn('status', ['Pending', 'pending', 'pending_payment', 'Slip Uploaded'])->count();
        $totalSpent           = Schema::hasColumn('orders', 'total_amount') ? (float) $orders->sum('total_amount') : 0;
        $recentUserOrders     = $orders->take(3);

        return view('user.dashboard', compact(
            'orders',
            'defaultAddress',
            'userOrdersCount',
            'inDeliveryCount',
            'deliveredOrdersCount',
            'slipReviewCount',
            'totalSpent',
            'recentUserOrders'
        ));
    })->name('user.dashboard');

    Route::get('/user/profile', function () {
        return view('user.profile');
    })->name('user.profile');

    Route::post('/user/profile', function (Request $request) {
        $user = $request->user();

        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'           => ['nullable', 'string', 'max:50'],
            'preferred_style' => ['nullable', 'string', 'max:100'],
            'size_preference' => ['nullable', 'string', 'max:50'],
            'password'        => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $rawData = [
            'name'            => $validated['name'],
            'email'           => $validated['email'],
            'phone'           => $validated['phone'] ?? null,
            'preferred_style' => $validated['preferred_style'] ?? null,
            'size_preference' => $validated['size_preference'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $rawData['password'] = Hash::make($validated['password']);
        }

        $data = [];
        foreach ($rawData as $column => $value) {
            if (Schema::hasColumn('users', $column)) {
                $data[$column] = $value;
            }
        }

        if (!empty($data)) {
            $user->update($data);
        }

        return back()->with('success', 'Profile အချက်အလက်များ သိမ်းဆည်းပြီးပါပြီ။');
    })->name('user.profile.update');

    Route::get('/user/address', [ShippingAddressController::class, 'index'])->name('user.address');

    Route::post('/user/address', function (Request $request) {
        $validated = $request->validate([
            'full_name'      => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'string', 'max:50'],
            'address_line_1' => ['required', 'string', 'max:500'],
            'address_line_2' => ['nullable', 'string', 'max:500'],
            'city'           => ['required', 'string', 'max:100'],
            'state_region'   => ['nullable', 'string', 'max:100'],
            'postal_code'    => ['nullable', 'string', 'max:30'],
        ]);

        $streetAddress = trim(
            $validated['address_line_1'] .
            (!empty($validated['address_line_2']) ? ', ' . $validated['address_line_2'] : '')
        );

        $township = $validated['state_region'] ?? null;

        $rawData = [
            'user_id'        => $request->user()?->id,
            'recipient_name' => $validated['full_name'],
            'phone'          => $validated['phone'],
            'city'           => $validated['city'],
            'township'       => $township,
            'street_address' => $streetAddress,
            'postal_code'    => $validated['postal_code'] ?? null,
            'is_default'     => 1,
        ];

        $data = [];
        foreach ($rawData as $col => $val) {
            if (Schema::hasColumn('shipping_addresses', $col)) {
                $data[$col] = $val;
            }
        }

        ShippingAddress::create($data);

        return back()->with('success', 'Address ကို Database ထဲ သိမ်းဆည်းပြီးပါပြီ။');
    })->name('user.address.store');

    Route::get('/user/checkout', [OrderController::class, 'checkout'])->name('user.checkout');

    Route::post('/user/checkout', function (Request $request) {
        $validated = $request->validate([
            'payment_method' => ['nullable', 'string', 'max:100'],
            'bank_name'      => ['nullable', 'string', 'max:150'],
            'account_name'   => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:100'],
            'amount'         => ['nullable', 'numeric', 'min:0'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'deposit_date'   => ['nullable', 'date'],
            'notes'          => ['nullable', 'string', 'max:1000'],
            'slip'           => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'payment_slip'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $slipFile = $request->file('slip') ?? $request->file('payment_slip');
        $slipPath = $slipFile ? $slipFile->store('payment_slips', 'public') : null;

        $totalAmount = $validated['amount'] ?? ($validated['deposit_amount'] ?? 168500);
        $userId = $request->user()?->id;

        $order = null;
        if (Schema::hasTable('orders')) {
            $orderRaw = [
                'user_id'      => $userId,
                'order_number' => 'GLA-' . strtoupper(uniqid()),
                'total_amount' => $totalAmount,
                'grand_total'  => $totalAmount,
                'status'       => 'pending_payment',
            ];

            $orderData = [];
            foreach ($orderRaw as $col => $val) {
                if (Schema::hasColumn('orders', $col)) {
                    $orderData[$col] = $val;
                }
            }

            if (!empty($orderData)) {
                $order = Order::create($orderData);
            }
        }

        if (Schema::hasTable('payments')) {
            $paymentRaw = [
                'order_id'       => $order?->id,
                'user_id'        => $userId,
                'payment_method' => $validated['payment_method'] ?? ($validated['bank_name'] ?? 'Bank Transfer'),
                'bank_name'      => $validated['bank_name'] ?? ($validated['payment_method'] ?? null),
                'account_name'   => $validated['account_name'] ?? null,
                'account_number' => $validated['account_number'] ?? null,
                'amount'         => $totalAmount,
                'deposit_date'   => $validated['deposit_date'] ?? now()->toDateString(),
                'slip_image'     => $slipPath,
                'slip_path'      => $slipPath,
                'notes'          => $validated['notes'] ?? null,
                'status'         => 'pending',
            ];

            $paymentData = [];
            foreach ($paymentRaw as $col => $val) {
                if (!is_null($val) && Schema::hasColumn('payments', $col)) {
                    $paymentData[$col] = $val;
                }
            }

            if (!empty($paymentData)) {
                Payment::create($paymentData);
            }
        }

        return back()->with('success', 'Checkout နှင့် Payment Slip ကို သိမ်းဆည်းပြီးပါပြီ။');
    })->name('user.checkout.store');
});