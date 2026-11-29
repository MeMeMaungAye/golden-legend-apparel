<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLA Apparel - Order Now Form</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background-color: #e6ebf2;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            padding: 36px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .order-wrapper {
            width: 100%;
            max-width: 660px;
            position: relative;
        }

        .order-card {
            background-color: #ffffff;
            box-shadow: 8px 8px 0px #cfd7e3;
            overflow: hidden;
        }

        .order-header {
            background-color: #091e47;
            color: #ffffff;
            padding: 18px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .order-title {
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.9px;
            text-transform: uppercase;
        }

        .header-badge-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            opacity: 0.9;
        }

        .order-body {
            padding: 26px 32px 34px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            color: #4b5563;
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            width: 100%;
            height: 36px;
            padding: 0 12px;
            font-size: 12.5px;
            color: #1f2937;
            background-color: #f3f5f8;
            border: 1px solid #b8c2cf;
            border-radius: 2px;
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff;
            border-color: #091e47;
        }

        .slip-box {
            position: relative;
            width: 100%;
            height: 36px;
            padding: 0 12px;
            background-color: #f3f5f8;
            border: 1px solid #b8c2cf;
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .slip-box:hover {
            background-color: #ffffff;
            border-color: #091e47;
        }

        .slip-text {
            font-size: 12px;
            color: #1f2937;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .slip-file-input {
            display: none;
        }

        .btn-confirm {
            margin-top: 12px;
            width: 100%;
            height: 48px;
            background-color: #091e47;
            color: #ffffff;
            border: none;
            border-radius: 2px;
            font-size: 12.5px;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-confirm:hover {
            background-color: #113273;
        }

        .alert-success {
            background-color: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            font-size: 12.5px;
            padding: 10px 14px;
            border-radius: 2px;
            margin-bottom: 16px;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            font-size: 12.5px;
            padding: 10px 14px;
            border-radius: 2px;
            margin-bottom: 16px;
        }

        @media (max-width: 560px) {
            .order-body {
                padding: 20px 18px 26px;
            }

            .order-header {
                padding: 16px 18px;
            }
        }
    </style>
</head>
<body>

    <div class="order-wrapper">
        <div class="order-card">
            <div class="order-header">
                <h1 class="order-title">GLA APPAREL - ORDER NOW FORM</h1>
                <span class="header-badge-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="9" y1="13" x2="15" y2="13"></line>
                        <line x1="9" y1="17" x2="15" y2="17"></line>
                    </svg>
                </span>
            </div>

            <div class="order-body">
                @if (session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/order-now') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Recipient Full Name -->
                    <div class="form-group">
                        <label for="recipient_name" class="form-label">Recipient Full Name:</label>
                        <input
                            type="text"
                            id="recipient_name"
                            name="recipient_name"
                            class="form-control"
                            value="{{ old('recipient_name', 'Mee Mee Maung Aye') }}"
                            required
                        >
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number:</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone', '+95 9 123456789') }}"
                            required
                        >
                    </div>

                    <!-- Delivery Address -->
                    <div class="form-group">
                        <label for="delivery_address" class="form-label">Delivery Address:</label>
                        <input
                            type="text"
                            id="delivery_address"
                            name="delivery_address"
                            class="form-control"
                            value="{{ old('delivery_address', 'No. 123, Pyay Road, Kamayut Tsp, Yangon') }}"
                            required
                        >
                    </div>

                    <!-- Select Apparel Size & Quantity -->
                    <div class="form-group">
                        <label for="size_qty" class="form-label">Select Apparel Size &amp; Quantity:</label>
                        <select id="size_qty" name="size_qty" class="form-select">
                            <option value="Size: Small (S) | Qty: 1" {{ old('size_qty') == 'Size: Small (S) | Qty: 1' ? 'selected' : '' }}>Size: Small (S) | Qty: 1</option>
                            <option value="Size: Medium (M) | Qty: 1" {{ old('size_qty') == 'Size: Medium (M) | Qty: 1' ? 'selected' : '' }}>Size: Medium (M) | Qty: 1</option>
                            <option value="Size: Large (L) | Qty: 1" {{ old('size_qty', 'Size: Large (L) | Qty: 1') == 'Size: Large (L) | Qty: 1' ? 'selected' : '' }}>Size: Large (L) | Qty: 1</option>
                            <option value="Size: Extra Large (XL) | Qty: 1" {{ old('size_qty') == 'Size: Extra Large (XL) | Qty: 1' ? 'selected' : '' }}>Size: Extra Large (XL) | Qty: 1</option>
                            <option value="Size: Large (L) | Qty: 2" {{ old('size_qty') == 'Size: Large (L) | Qty: 2' ? 'selected' : '' }}>Size: Large (L) | Qty: 2</option>
                        </select>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-group">
                        <label for="payment_method" class="form-label">Payment Method:</label>
                        <select id="payment_method" name="payment_method" class="form-select">
                            <option value="KBZPay / Wave Money Transfer" {{ old('payment_method', 'KBZPay / Wave Money Transfer') == 'KBZPay / Wave Money Transfer' ? 'selected' : '' }}>KBZPay / Wave Money Transfer</option>
                            <option value="CB Pay / AYA Pay" {{ old('payment_method') == 'CB Pay / AYA Pay' ? 'selected' : '' }}>CB Pay / AYA Pay</option>
                            <option value="Cash on Delivery (COD)" {{ old('payment_method') == 'Cash on Delivery (COD)' ? 'selected' : '' }}>Cash on Delivery (COD)</option>
                            <option value="Bank Transfer" {{ old('payment_method') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                    </div>

                    <!-- Upload Payment Slip (Optional) -->
                    <div class="form-group">
                        <label for="payment_slip" class="form-label">Upload Payment Slip (Optional):</label>
                        <label for="payment_slip" class="slip-box">
                            <span id="slipFileName" class="slip-text">[ Attached: kpay_receipt.jpg ]</span>
                        </label>
                        <input
                            type="file"
                            id="payment_slip"
                            name="payment_slip"
                            class="slip-file-input"
                            accept="image/*"
                            onchange="updateSlipFileName(this)"
                        >
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-confirm">CONFIRM &amp; PLACE ORDER</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateSlipFileName(input) {
            var label = document.getElementById("slipFileName");
            if (input.files && input.files.length > 0) {
                label.textContent = "[ Attached: " + input.files[0].name + " ]";
            } else {
                label.textContent = "[ Attached: kpay_receipt.jpg ]";
            }
        }
    </script>
</body>
</html>