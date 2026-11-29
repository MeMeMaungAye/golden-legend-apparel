<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Checkout &amp; Payment</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #061c46 0%, #0b2d6e 55%, #051636 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            padding: 24px 18px 44px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .checkout-wrapper {
            width: 100%;
            max-width: 1120px;
        }

        /* Top Page Title */
        .page-top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .page-main-title {
            color: #ffffff;
            font-size: 22px;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            font-family: Georgia, "Times New Roman", serif;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .page-main-title span.divider {
            opacity: 0.75;
        }

        .back-link {
            font-size: 12.5px;
            color: #cbd5e1;
            text-decoration: none;
        }

        .back-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Main Checkout Card */
        .checkout-card {
            background-color: #f3f5f8;
            border-radius: 6px;
            padding: 16px 18px 20px;
            box-shadow: 0 22px 48px rgba(2, 10, 26, 0.48);
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 0.88fr 1.38fr 1.05fr;
            gap: 14px;
            align-items: stretch;
        }

        .panel-box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .panel-header {
            background-color: #071e4b;
            color: #ffffff;
            height: 28px;
            padding: 0 11px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .panel-body {
            padding: 11px 12px 13px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Left Column: Order Summary */
        .cart-section-label {
            font-size: 10.5px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .cart-items-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .cart-item-row {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .cart-thumb {
            width: 34px;
            height: 38px;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            font-weight: 700;
            color: #ffffff;
        }

        .thumb-gold {
            background: linear-gradient(135deg, #c69c6d 0%, #8c6239 100%);
        }

        .thumb-blue {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        .thumb-navy {
            background: linear-gradient(135deg, #1e3a8a 0%, #071e4b 100%);
        }

        .cart-item-meta {
            font-size: 10px;
            line-height: 1.35;
            color: #1e293b;
        }

        .cart-item-title {
            font-weight: 700;
            text-transform: uppercase;
        }

        .cart-item-qty {
            color: #475569;
            font-weight: 600;
        }

        .qty-select-inline {
            margin-top: 2px;
            height: 20px;
            font-size: 10px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 2px;
            padding: 0 4px;
        }

        .summary-totals-list {
            padding-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 10.5px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-val {
            font-weight: 600;
            color: #334155;
        }

        .summary-grand {
            font-size: 11px;
            color: #071e4b;
            padding-top: 2px;
        }

        /* Middle Column: Payment Method & Details */
        .sub-heading {
            font-size: 10.5px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .bank-cards-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 6px;
            margin-bottom: 12px;
        }

        .bank-tile {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            background-color: #ffffff;
            padding: 5px 3px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            cursor: pointer;
            min-height: 44px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .bank-tile.selected {
            border-color: #071e4b;
            box-shadow: 0 0 0 1px #071e4b;
            background-color: #f8fafc;
        }

        .bank-tile-name {
            font-size: 8.5px;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
        }

        .form-row-grid {
            display: grid;
            grid-template-columns: 125px 1fr;
            gap: 8px 10px;
            align-items: center;
            margin-bottom: 8px;
        }

        .form-row-grid:last-child {
            margin-bottom: 0;
        }

        .field-label-inline {
            font-size: 10.2px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .form-control,
        .form-select {
            width: 100%;
            height: 28px;
            padding: 0 8px;
            font-size: 11px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
        }

        .form-control.bold-val {
            font-weight: 600;
            color: #0f172a;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #071e4b;
        }

        .date-box-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .date-placeholder-txt {
            position: absolute;
            left: 8px;
            font-size: 10.5px;
            color: #64748b;
            pointer-events: none;
        }

        /* Right Column: Slip Upload & Confirm */
        .slip-dropzone {
            border: 1px dashed #94a3b8;
            border-radius: 4px;
            background-color: #f8fafc;
            min-height: 98px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .slip-dropzone:hover {
            border-color: #071e4b;
            background-color: #eff6ff;
        }

        .plus-receipt-row {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #475569;
            margin-bottom: 5px;
        }

        .slip-hint {
            font-size: 10.5px;
            line-height: 1.35;
            color: #334155;
        }

        .preview-strip {
            margin-top: 7px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .preview-thumb-box {
            position: relative;
            width: 34px;
            height: 36px;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
            background: linear-gradient(135deg, #c69c6d 0%, #8c6239 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 8.5px;
            font-weight: 700;
            overflow: hidden;
        }

        .preview-thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .clear-thumb-btn {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #475569;
            font-size: 10px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .slip-file-name {
            font-size: 10px;
            color: #475569;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 180px;
        }

        .notes-area {
            width: 100%;
            height: 46px;
            padding: 6px 8px;
            font-size: 11px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            resize: none;
            outline: none;
        }

        .notes-area:focus {
            border-color: #071e4b;
        }

        .confirm-check-row {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
            font-size: 9.8px;
            font-weight: 600;
            color: #1e293b;
            text-transform: uppercase;
            cursor: pointer;
        }

        .confirm-check-row input[type="checkbox"] {
            width: 13px;
            height: 13px;
            accent-color: #071e4b;
            flex-shrink: 0;
        }

        .right-actions-row {
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .btn-back-cart {
            height: 28px;
            padding: 0 11px;
            background-color: #e2e8f0;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-back-cart:hover {
            background-color: #cbd5e1;
        }

        .btn-submit-payment {
            height: 28px;
            padding: 0 13px;
            background-color: #4a72a8;
            color: #ffffff;
            border: 1px solid #3a5d8c;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
        }

        .btn-submit-payment:hover {
            background-color: #365a8c;
        }

        .hidden-file-input {
            display: none;
        }

        @media (max-width: 980px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .page-main-title {
                font-size: 16px;
            }

            .form-row-grid {
                grid-template-columns: 1fr;
                gap: 4px;
            }
        }
    </style>
</head>

<body>

    <div class="checkout-wrapper">
        <!-- Top Page Title -->
        <div class="page-top-header">
            <h1 class="page-main-title">
                <span>USER DASHBOARD</span>
                <span class="divider">|</span>
                <span>CHECKOUT &amp; PAYMENT</span>
                <span aria-hidden="true" style="display:inline-flex;align-items:center;gap:6px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <line x1="2" y1="10" x2="22" y2="10"></line>
                    </svg>
                </span>
            </h1>
            <a href="{{ route('user.dashboard') }}" class="back-link">&larr; User Dashboard</a>
        </div>

        <!-- Main Card -->
        <form action="{{ route('user.checkout.store') }}" method="POST" enctype="multipart/form-data"
            class="checkout-card">
            @csrf

            @if ($errors->any())
                <div style="background:#fee2e2;color:#991b1b;padding:10px;margin-bottom:12px;border-radius:6px;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div style="background:#dcfce7;color:#166534;padding:10px;margin-bottom:12px;border-radius:6px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="checkout-grid">
                <!-- COLUMN 1: ORDER SUMMARY -->
                <section class="panel-box">
                    <div class="panel-header">
                        <span>ORDER SUMMARY</span>
                        <span aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="panel-body">
                        <div>
                            <div class="cart-section-label">LIST OT THE CART</div>

                            <div class="cart-items-list">
                                <!-- Item 1 -->
                                <div class="cart-item-row">
                                    <div class="cart-thumb thumb-gold">SUIT</div>
                                    <div class="cart-item-meta">
                                        <div class="cart-item-title">ITEM 1: GOLDEN HARVEST SUIT (M)</div>
                                        <div class="cart-item-qty">QTY: 1</div>
                                    </div>
                                </div>

                                <!-- Item 2 -->
                                <div class="cart-item-row">
                                    <div class="cart-thumb thumb-blue">SHIRT</div>
                                    <div class="cart-item-meta">
                                        <div class="cart-item-title">ITEM 2: AZURE BREEZE SHIRT (L)</div>
                                        <div class="cart-item-qty">QTY: 1</div>
                                    </div>
                                </div>

                                <!-- Item 3 -->
                                <div class="cart-item-row">
                                    <div class="cart-thumb thumb-navy">SHIRT</div>
                                    <div class="cart-item-meta">
                                        <div class="cart-item-title">ITEM 3: GOLDEN MAYE SHIRT (L)</div>
                                        <div class="cart-item-qty">QTY: 1</div>
                                        <select class="qty-select-inline" aria-label="Item Quantity">
                                            <option value="1" selected>Qty: 1</option>
                                            <option value="2">Qty: 2</option>
                                            <option value="3">Qty: 3</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="summary-totals-list">
                            <div class="summary-line">
                                <span>SUBTOTAL</span>
                                <span class="summary-val">165,000 MMK</span>
                            </div>
                            <div class="summary-line">
                                <span>DELIVERY FEE</span>
                                <span class="summary-val">3,500 MMK</span>
                            </div>
                            <div class="summary-line">
                                <span>DISCOUNT</span>
                                <span class="summary-val">0 MMK</span>
                            </div>
                            <div class="summary-line">
                                <span>TAX</span>
                                <span class="summary-val">0 MMK</span>
                            </div>
                            <div class="summary-line summary-grand">
                                <span>TOTAL AMOUNT DUE</span>
                                <span>168,500 MMK</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- COLUMN 2: CHECKOUT & PAYMENT SLIP UPLOAD -->
                <section class="panel-box">
                    <div class="panel-header">
                        <span>CHECKOUT &amp; PAYMENT SLIP UPLOAD</span>
                    </div>

                    <div class="panel-body">
                        <div>
                            <div class="sub-heading">SELECT PAYMENT METHOD</div>
                            <input type="hidden" id="selectedBankInput" name="payment_method" value="KBZ Bank">

                            <!-- 5 Bank Tiles -->
                            <div class="bank-cards-row">
                                <!-- AYA Bank -->
                                <div class="bank-tile" onclick="selectBank(this, 'AYA Bank', 'aya_bank')">
                                    <svg width="18" height="18" viewBox="0 0 24 24">
                                        <circle cx="12" cy="11" r="7" fill="#dc2626"></circle>
                                        <polygon points="12,7 16,14 8,14" fill="#ffffff"></polygon>
                                    </svg>
                                    <span class="bank-tile-name">AYA Bank</span>
                                </div>

                                <!-- KBZ Bank -->
                                <div class="bank-tile selected" onclick="selectBank(this, 'KBZ Bank', 'kbz_bank')">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="#1d4ed8" stroke-width="2">
                                        <polygon points="12,3 21,19 3,19"></polygon>
                                        <line x1="12" y1="8" x2="12" y2="16"></line>
                                    </svg>
                                    <span class="bank-tile-name" style="color:#1d4ed8;">KBZ BANK</span>
                                </div>

                                <!-- CB Bank 1 -->
                                <div class="bank-tile" onclick="selectBank(this, 'CB Bank', 'cb_bank')">
                                    <svg width="20" height="14" viewBox="0 0 24 16" fill="none">
                                        <path d="M3 13 A9 9 0 0 1 21 13" stroke="#16a34a" stroke-width="2"></path>
                                        <path d="M6 13 A6 6 0 0 1 18 13" stroke="#eab308" stroke-width="2"></path>
                                        <path d="M9 13 A3 3 0 0 1 15 13" stroke="#dc2626" stroke-width="2"></path>
                                    </svg>
                                    <span class="bank-tile-name" style="color:#ca8a04;">CB BANK</span>
                                </div>

                                <!-- CB Bank 2 -->
                                <div class="bank-tile" onclick="selectBank(this, 'CB Bank', 'cb_bank')">
                                    <svg width="20" height="14" viewBox="0 0 24 16" fill="none">
                                        <path d="M3 13 A9 9 0 0 1 21 13" stroke="#16a34a" stroke-width="2"></path>
                                        <path d="M6 13 A6 6 0 0 1 18 13" stroke="#eab308" stroke-width="2"></path>
                                        <path d="M9 13 A3 3 0 0 1 15 13" stroke="#dc2626" stroke-width="2"></path>
                                    </svg>
                                    <span class="bank-tile-name" style="color:#ca8a04;">CB BANK</span>
                                </div>

                                <!-- Yoma Bank -->
                                <div class="bank-tile" onclick="selectBank(this, 'Yoma Bank', 'yoma_bank')">
                                    <svg width="18" height="18" viewBox="0 0 24 24">
                                        <path d="M12 3c4 4 6 7 6 11a6 6 0 0 1-12 0c0-4 2-7 6-11z" fill="#ef4444">
                                        </path>
                                        <path d="M7 13c2-1 4 0 5 2s3 2 5 1" stroke="#ffffff" stroke-width="1.5"
                                            fill="none"></path>
                                    </svg>
                                    <span class="bank-tile-name" style="color:#dc2626;">Yoma Bank</span>
                                </div>
                            </div>

                            <!-- Bank Account Name -->
                            <div class="form-row-grid">
                                <label for="bank_account_name" class="field-label-inline">BANK ACCOUNT NAME</label>
                                <input type="text" id="bank_account_name" name="bank_account_name"
                                    class="form-control bold-val" value="GLA APPAREL" readonly>
                            </div>

                            <!-- Bank Account Number -->
                            <div class="form-row-grid">
                                <label for="bank_account_number" class="field-label-inline">BANK ACCOUNT
                                    NUMBER</label>
                                <input type="text" id="bank_account_number" name="bank_account_number"
                                    class="form-control bold-val" value="1234 5678 9012 3456" readonly>
                            </div>

                            <!-- Bank Name -->
                            <div class="form-row-grid">
                                <label for="bank_name" class="field-label-inline">
                                    <span>BANK NAME</span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                        stroke="#475569" stroke-width="2">
                                        <path d="M3 10l9-6 9 6"></path>
                                        <path d="M5 10v8M12 10v8M19 10v8M3 18h18"></path>
                                    </svg>
                                </label>
                                <select id="bank_name" name="bank_name" class="form-select">
                                    <option value="" selected>BANK NAME</option>
                                    <option value="kbz_bank">KBZ Bank</option>
                                    <option value="aya_bank">AYA Bank</option>
                                    <option value="cb_bank">CB Bank</option>
                                    <option value="yoma_bank">Yoma Bank</option>
                                </select>
                            </div>

                            <!-- Deposit Amount (MMK) -->
                            <div class="form-row-grid">
                                <label for="deposit_amount" class="field-label-inline">DEPOSIT AMOUNT (MMK)</label>
                                <input type="number" min="0" id="deposit_amount" name="deposit_amount"
                                    class="form-control" placeholder="168500">
                            </div>

                            <!-- Deposit Date -->
                            <div class="form-row-grid">
                                <label for="deposit_date" class="field-label-inline">
                                    <span>DEPOSIT DATE</span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                        stroke="#475569" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                </label>
                                <div class="date-box-wrap">
                                    <input type="date" id="deposit_date" name="deposit_date" class="form-control"
                                        onchange="toggleDatePlaceholder(this)">
                                    <span id="datePlaceholder" class="date-placeholder-txt">Datepicker</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- COLUMN 3: UPLOAD PAYMENT SLIP / RECEIPT -->
                <section class="panel-box">
                    <div class="panel-header">
                        <span>UPLOAD PAYMENT SLIP / RECEIPT</span>
                        <span aria-hidden="true" style="display:inline-flex;align-items:center;gap:5px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8">
                                <path d="M3 10l9-6 9 6"></path>
                                <path d="M5 10v8M19 10v8M3 18h18"></path>
                            </svg>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                        </span>
                    </div>

                    <div class="panel-body">
                        <div>
                            <!-- Dropzone -->
                            <label for="slipUploadInput" class="slip-dropzone">
                                <div class="plus-receipt-row" aria-hidden="true">
                                    <span style="font-size:20px;font-weight:400;line-height:1;">+</span>
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <path d="M12 17v-5"></path>
                                        <polyline points="9.5 14.5 12 12 14.5 14.5"></polyline>
                                    </svg>
                                </div>
                                <div class="slip-hint">
                                    Drag &amp; drop file or click to upload<br>
                                    (JPEG, PNG, PDF)
                                </div>
                            </label>
                            <input type="file" id="slipUploadInput" name="payment_slip" class="hidden-file-input"
                                accept=".jpg,.jpeg,.png,.pdf" onchange="handleSlipUpload(this)">

                            <!-- Thumbnail Preview Strip -->
                            <div class="preview-strip">
                                <div style="display:flex;align-items:center;gap:6px;">
                                    <div id="slipPreviewBox" class="preview-thumb-box">
                                        <span id="slipFallbackText">SLIP</span>
                                    </div>
                                    <button type="button" class="clear-thumb-btn" onclick="clearSlipPreview()"
                                        aria-label="Remove Slip">&times;</button>
                                </div>
                                <span id="slipFileNameLabel" class="slip-file-name">kpay_receipt.jpg</span>
                            </div>

                            <!-- Additional Notes -->
                            <div style="margin-top:10px;">
                                <label for="additional_notes" class="field-label-inline"
                                    style="margin-bottom:5px;">ADDITIONAL NOTES (Optional)</label>
                                <textarea id="additional_notes" name="notes" class="notes-area"></textarea>
                            </div>

                            <!-- Confirmation Checkbox -->
                            <label class="confirm-check-row">
                                <input type="checkbox" name="confirm_payment" value="1" required>
                                <span>I CONFIRM THE PAYMENT IS ACCURATE AND COMPLETE</span>
                            </label>
                        </div>

                        <!-- Bottom Actions -->
                        <div class="right-actions-row">
                            <a href="{{ url('/order-now') }}" class="btn-back-cart">BACK TO CART</a>
                            <button type="submit" class="btn-submit-payment">SUBMIT PAYMENT</button>
                        </div>
                    </div>
                </section>
            </div>
        </form>
    </div>

    <script>
        function selectBank(tile, displayName, selectValue) {
            var tiles = document.querySelectorAll(".bank-tile");
            for (var i = 0; i < tiles.length; i++) {
                tiles[i].classList.remove("selected");
            }
            tile.classList.add("selected");
            document.getElementById("selectedBankInput").value = displayName;
            var bankSelect = document.getElementById("bank_name");
            if (bankSelect) {
                bankSelect.value = selectValue;
            }
        }

        function toggleDatePlaceholder(input) {
            var ph = document.getElementById("datePlaceholder");
            if (ph) {
                ph.style.display = input.value ? "none" : "inline";
            }
        }

        function handleSlipUpload(input) {
            var lbl = document.getElementById("slipFileNameLabel");
            var box = document.getElementById("slipPreviewBox");
            if (!input.files || input.files.length === 0) return;

            var file = input.files[0];
            lbl.textContent = file.name;

            if (file.type && file.type.startsWith("image/")) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    box.innerHTML = '<img src="' + e.target.result + '" alt="Payment Slip">';
                };
                reader.readAsDataURL(file);
            } else {
                box.innerHTML = '<span>PDF</span>';
            }
        }

        function clearSlipPreview() {
            var input = document.getElementById("slipUploadInput");
            var lbl = document.getElementById("slipFileNameLabel");
            var box = document.getElementById("slipPreviewBox");
            if (input) input.value = "";
            if (lbl) lbl.textContent = "No file attached";
            if (box) box.innerHTML = '<span>SLIP</span>';
        }
    </script>
</body>

</html>
