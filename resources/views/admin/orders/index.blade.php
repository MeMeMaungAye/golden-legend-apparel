<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Order, Payment &amp; Shipping Management</title>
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

        .order-admin-wrapper {
            width: 100%;
            max-width: 1180px;
        }

        /* Header */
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
        }

        .page-main-title span.divider {
            margin: 0 6px;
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

        /* Mode Tabs */
        .mode-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: -1px;
            position: relative;
            z-index: 2;
        }

        .mode-tab-btn {
            height: 32px;
            padding: 0 16px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: none;
            border-radius: 5px 5px 0 0;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .mode-tab-btn.active {
            background-color: #071e4b;
            color: #ffffff;
        }

        .mode-tab-btn:not(.active) {
            background-color: #163263;
            color: #cbd5e1;
        }

        .mode-tab-btn:not(.active):hover {
            background-color: #1e3f7a;
            color: #ffffff;
        }

        /* Main Card */
        .order-card {
            background-color: #f3f5f8;
            border-radius: 0 6px 6px 6px;
            padding: 16px 18px 20px;
            box-shadow: 0 20px 45px rgba(2, 10, 26, 0.45);
        }

        /* 3-Column Master Grid */
        .master-grid {
            display: grid;
            grid-template-columns: 0.92fr 1.65fr 1fr;
            gap: 12px;
            align-items: start;
        }

        .col-stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .section-box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .section-header {
            background-color: #071e4b;
            color: #ffffff;
            height: 26px;
            padding: 0 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .section-body {
            padding: 10px 11px 12px;
        }

        .field-group {
            margin-bottom: 8px;
        }

        .field-group:last-child {
            margin-bottom: 0;
        }

        .field-label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 3px;
        }

        .form-control,
        .form-select {
            width: 100%;
            height: 29px;
            padding: 0 8px;
            font-size: 11px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #071e4b;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon .form-control {
            padding-right: 26px;
        }

        .right-icon {
            position: absolute;
            right: 7px;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        /* Low Stock Items Box */
        .low-stock-box {
            margin-top: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            background-color: #ffffff;
        }

        .low-stock-header {
            background-color: #071e4b;
            color: #ffffff;
            height: 23px;
            padding: 0 9px;
            display: flex;
            align-items: center;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .low-stock-list {
            padding: 7px 9px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .low-stock-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10.2px;
            color: #334155;
            cursor: pointer;
        }

        .low-stock-item input[type="checkbox"] {
            width: 12px;
            height: 12px;
            accent-color: #071e4b;
            flex-shrink: 0;
        }

        /* Product Items & Stock Grid */
        .items-grid {
            display: grid;
            grid-template-columns: 1.25fr 1fr 0.85fr 0.72fr 0.95fr;
            gap: 6px 6px;
            align-items: center;
        }

        .item-head {
            font-size: 10.5px;
            font-weight: 600;
            color: #334155;
        }

        .item-control,
        .item-select {
            width: 100%;
            height: 26px;
            padding: 0 6px;
            font-size: 10.8px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
        }

        .item-select.muted-text {
            color: #94a3b8;
        }

        .line-total-cell {
            position: relative;
            display: flex;
            align-items: center;
        }

        .line-total-cell .item-control {
            padding-right: 22px;
            background-color: #f8fafc;
        }

        .line-total-icon {
            position: absolute;
            right: 6px;
            color: #64748b;
            display: inline-flex;
        }

        /* Amount Summary Strip inside Items Box */
        .items-bottom-summary {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: 8px 14px;
            align-items: center;
        }

        .summary-mini-label {
            font-size: 10.5px;
            color: #475569;
        }

        .summary-mini-input {
            width: 100%;
            height: 25px;
            padding: 0 8px;
            font-size: 10.5px;
            color: #64748b;
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            text-align: right;
            outline: none;
        }

        /* Shipping & Delivery Grid */
        .shipping-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px 10px;
            align-items: start;
        }

        .unit-box-inline {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .unit-badge {
            height: 29px;
            padding: 0 7px;
            background-color: #e2e8f0;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
            color: #334155;
            display: inline-flex;
            align-items: center;
        }

        /* Payment Info Split Row */
        .payment-top-split {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 6px;
            align-items: end;
            margin-bottom: 8px;
        }

        .slip-upload-btn {
            height: 29px;
            padding: 0 7px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10px;
            color: #475569;
            cursor: pointer;
            overflow: hidden;
        }

        .slip-upload-btn span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .paid-split-row {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 4px;
            align-items: center;
        }

        .paid-split-input {
            width: 100%;
            height: 27px;
            padding: 0 6px;
            font-size: 10.2px;
            color: #64748b;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            text-align: center;
            outline: none;
        }

        /* Order Summary & Totals Box */
        .totals-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 11px;
            color: #334155;
        }

        .totals-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .totals-mini-input {
            width: 82px;
            height: 24px;
            padding: 0 6px;
            font-size: 10.5px;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            text-align: right;
            outline: none;
        }

        .grand-total-row {
            margin-top: 4px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            font-weight: 700;
            color: #071e4b;
        }

        .btn-save-order {
            margin-top: 10px;
            width: 100%;
            height: 34px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 10.8px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-save-order:hover {
            background-color: #1d4ed8;
        }

        /* Order List Tab Panel */
        .order-list-panel {
            display: none;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 14px;
        }

        .order-list-panel.active {
            display: block;
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            color: #1e293b;
        }

        .order-table th,
        .order-table td {
            padding: 9px 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        .order-table th {
            background-color: #071e4b;
            color: #ffffff;
            font-size: 11px;
            text-transform: uppercase;
        }

        .hidden-file {
            display: none;
        }

        @media (max-width: 1020px) {
            .master-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 680px) {
            .shipping-grid {
                grid-template-columns: 1fr;
            }

            .items-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .item-head {
                display: none;
            }
        }

        @media print {
    body.printing-order-list .page-top-header .back-link,
    body.printing-order-list .mode-tabs,
    body.printing-order-list #newOrderFormPanel,
    body.printing-order-list .order-list-actions {
        display: none !important;
    }

    body.printing-order-list,
    body.printing-order-list .order-admin-wrapper,
    body.printing-order-list .order-card,
    body.printing-order-list #orderListPanel {
        display: block !important;
        background: #ffffff !important;
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    body.printing-order-list .order-table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    body.printing-order-list .order-table th,
    body.printing-order-list .order-table td {
        border: 1px solid #cbd5e1 !important;
        padding: 6px 8px !important;
        color: #000000 !important;
    }
}
    </style>
</head>

<body>

    <div class="order-admin-wrapper">
        <!-- Top Title -->
        <div class="page-top-header">
            <h1 class="page-main-title">
                ADMIN DASHBOARD <span class="divider">|</span> ORDER, PAYMENT &amp; SHIPPING MANAGEMENT
            </h1>
            <a href="{{ route('admin.dashboard') }}" class="back-link">&larr; Main Dashboard</a>
        </div>

        <!-- Tabs -->
        <div class="mode-tabs">
            <button type="button" id="tabNewOrder" class="mode-tab-btn active" onclick="switchOrderTab('new')">
                + NEW ORDER
            </button>
            <button type="button" id="tabOrderList" class="mode-tab-btn" onclick="switchOrderTab('list')">
                ORDER LIST
            </button>
        </div>

        <!-- Main Card -->
        <div class="order-card">
            <form id="newOrderFormPanel" action="{{ route('admin.orders.update') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="master-grid">
                    <!-- LEFT COLUMN: ORDER & CUSTOMER INFO + LOW STOCK ITEMS -->
                    <div class="col-stack">
                        <section class="section-box">
                            <div class="section-header">
                                <span>ORDER &amp; CUSTOMER INFO</span>
                                <span class="right-icon" style="position:static;color:#fff;" aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="field-group">
                                    <label for="order_id" class="field-label">Order ID</label>
                                    <input type="text" id="order_id" name="order_number" class="form-control"
                                        placeholder="e.g., #GLA-ORD-12345" required>
                                </div>

                                <div class="field-group">
                                    <label for="customer_name" class="field-label">Customer Name</label>
                                    <input type="text" id="customer_name" name="recipient_name" class="form-control"
                                        placeholder="e.g., No No or Customer Name">
                                </div>

                                <div class="field-group">
                                    <label for="contact_number" class="field-label">Contact Number</label>
                                    <input type="text" id="contact_number" name="phone" class="form-control"
                                        placeholder="Contact Number">
                                </div>

                                <div class="field-group">
                                    <label for="order_date" class="field-label">Order Date</label>
                                    <div class="input-with-icon">
                                        <input type="date" id="order_date" name="order_date" class="form-control">
                                    </div>
                                </div>

                                <div class="field-group">
                                    <label for="order_status" class="field-label">Order Status</label>
                                    <select id="order_status" name="order_status" class="form-select">
                                        <option value="Shipped" selected>e.g., Shipped</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Confirmed">Confirmed</option>
                                        <option value="Ready to Ship">Ready to Ship</option>
                                        <option value="Delivered">Delivered</option>
                                        <option value="Cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </section>

                        <!-- LOW STOCK ITEMS -->
                        <div class="low-stock-box">
                            <div class="low-stock-header">LOW STOCK ITEMS</div>
                            <div class="low-stock-list">
                                <label class="low-stock-item">
                                    <input type="checkbox" name="low_stock[]" value="GLA-SU-001">
                                    <span>Low Stock SKU: GLA-SU-001 (Jacket M)</span>
                                </label>
                                <label class="low-stock-item">
                                    <input type="checkbox" name="low_stock[]" value="GLA-SU-002">
                                    <span>Low Stock SKU: GLA-SU-002 (Pants L)</span>
                                </label>
                                <label class="low-stock-item">
                                    <input type="checkbox" name="low_stock[]" value="GLA-SU-003">
                                    <span>Low Stock SKU: GLA-SU-003 (Shirt S)</span>
                                </label>
                                <label class="low-stock-item">
                                    <input type="checkbox" name="low_stock[]" value="GLA-SU-004">
                                    <span>Out of Stock SKU: GLA-SU-004 (Tie)</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- CENTER COLUMN: PRODUCT ITEMS & STOCK + SHIPPING & DELIVERY -->
                    <div class="col-stack">
                        <!-- PRODUCT ITEMS & STOCK -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>PRODUCT ITEMS &amp; STOCK</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <polyline points="3 17 9 11 13 15 21 7"></polyline>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="items-grid">
                                    <div class="item-head">Item Name</div>
                                    <div class="item-head">SKU / Code</div>
                                    <div class="item-head">Color</div>
                                    <div class="item-head">Quantity</div>
                                    <div class="item-head">Line Total</div>

                                    <!-- Row 1 -->
                                    <input type="text" name="items[0][name]" class="item-control"
                                        value="Golden Legend Suit" data-price="85000">
                                    <select name="items[0][sku]" class="item-select">
                                        <option value="GLA-SU-001" selected>GLA-SU-001</option>
                                        <option value="GLA-SH-014">GLA-SH-014</option>
                                        <option value="GLA-JK-009">GLA-JK-009</option>
                                    </select>
                                    <select name="items[0][color]" class="item-select">
                                        <option value="Blue" selected>Blue</option>
                                        <option value="Black">Black</option>
                                        <option value="Navy">Navy</option>
                                    </select>
                                    <input type="number" min="0" name="items[0][qty]"
                                        class="item-control item-qty" data-unit-price="85000"
                                        oninput="recalcOrderTotals()">
                                    <div class="line-total-cell">
                                        <input type="text" name="items[0][line_total]"
                                            class="item-control line-total-val" readonly>
                                        <span class="line-total-icon" aria-hidden="true">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <rect x="3" y="3" width="18" height="18" rx="2">
                                                </rect>
                                            </svg>
                                        </span>
                                    </div>

                                    <!-- Row 2 -->
                                    <select name="items[1][size]" class="item-select muted-text">
                                        <option value="" selected>S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                    </select>
                                    <select name="items[1][sku]" class="item-select">
                                        <option value="M" selected>M</option>
                                        <option value="GLA-SU-001">GLA-SU-001</option>
                                        <option value="GLA-SH-014">GLA-SH-014</option>
                                    </select>
                                    <select name="items[1][color]" class="item-select">
                                        <option value="Blue" selected>Blue</option>
                                        <option value="Black">Black</option>
                                        <option value="Navy">Navy</option>
                                    </select>
                                    <input type="number" min="0" name="items[1][qty]"
                                        class="item-control item-qty" data-unit-price="42000"
                                        oninput="recalcOrderTotals()">
                                    <input type="text" name="items[1][line_total]"
                                        class="item-control line-total-val" readonly>

                                    <!-- Row 3 -->
                                    <select name="items[2][size]" class="item-select">
                                        <option value="M" selected>M</option>
                                        <option value="S">S</option>
                                        <option value="L">L</option>
                                    </select>
                                    <select name="items[2][sku]" class="item-select">
                                        <option value="L" selected>L</option>
                                        <option value="GLA-SU-001">GLA-SU-001</option>
                                    </select>
                                    <select name="items[2][color]" class="item-select">
                                        <option value="Blue" selected>Blue</option>
                                        <option value="Black">Black</option>
                                    </select>
                                    <input type="number" min="0" name="items[2][qty]"
                                        class="item-control item-qty" data-unit-price="42000"
                                        oninput="recalcOrderTotals()">
                                    <input type="text" name="items[2][line_total]"
                                        class="item-control line-total-val" readonly>

                                    <!-- Row 4 -->
                                    <select name="items[3][size]" class="item-select">
                                        <option value="L" selected>L</option>
                                        <option value="XL">XL</option>
                                    </select>
                                    <select name="items[3][sku]" class="item-select">
                                        <option value="L" selected>L</option>
                                        <option value="XL">XL</option>
                                    </select>
                                    <select name="items[3][color]" class="item-select">
                                        <option value="Black" selected>Black</option>
                                        <option value="Blue">Blue</option>
                                    </select>
                                    <input type="number" min="0" name="items[3][qty]"
                                        class="item-control item-qty" data-unit-price="68000"
                                        oninput="recalcOrderTotals()">
                                    <input type="text" name="items[3][line_total]"
                                        class="item-control line-total-val" readonly>

                                    <!-- Row 5 -->
                                    <select name="items[4][size]" class="item-select muted-text">
                                        <option value="XL" selected>XL</option>
                                        <option value="L">L</option>
                                    </select>
                                    <select name="items[4][sku]" class="item-select muted-text">
                                        <option value="XL" selected>XL</option>
                                        <option value="L">L</option>
                                    </select>
                                    <select name="items[4][color]" class="item-select muted-text">
                                        <option value="Black" selected>Black</option>
                                        <option value="Blue">Blue</option>
                                    </select>
                                    <input type="number" min="0" name="items[4][qty]"
                                        class="item-control item-qty" data-unit-price="68000"
                                        oninput="recalcOrderTotals()">
                                    <input type="text" name="items[4][line_total]"
                                        class="item-control line-total-val" readonly>
                                </div>

                                <div class="items-bottom-summary">
                                    <span class="summary-mini-label">Total Amount</span>
                                    <input type="text" id="miniTotalAmount" class="summary-mini-input"
                                        value="MMK / USD" readonly>

                                    <span class="summary-mini-label">Amount Paid</span>
                                    <input type="text" id="miniAmountPaid" class="summary-mini-input"
                                        value="MMK / USD" readonly>

                                    <span class="summary-mini-label">Remaining Balance</span>
                                    <input type="text" id="miniRemainingBalance" class="summary-mini-input"
                                        value="MMK / USD" readonly>
                                </div>
                            </div>
                        </section>

                        <!-- SHIPPING & DELIVERY -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>SHIPPING &amp; DELIVERY</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="1" y="3" width="15" height="13"></rect>
                                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="shipping-grid">
                                    <!-- Row 1 -->
                                    <div>
                                        <label for="shipping_address" class="field-label">Shipping Address</label>
                                        <input type="text" id="shipping_address" name="shipping_address"
                                            class="form-control">
                                    </div>
                                    <div>
                                        <label for="delivery_type" class="field-label">Delivery Type</label>
                                        <select id="delivery_type" name="delivery_type" class="form-select">
                                            <option value="Standard" selected>e.g., Standard/Express</option>
                                            <option value="Express">Express Delivery</option>
                                            <option value="Standard">Standard Delivery</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="tracking_id" class="field-label">Tracking ID</label>
                                        <input type="text" id="tracking_id" name="tracking_id"
                                            class="form-control">
                                    </div>

                                    <!-- Row 2 -->
                                    <div>
                                        <label for="city_zone" class="field-label">City/Zone</label>
                                        <select id="city_zone" name="city" class="form-select">
                                            <option value="">Select City/Zone</option>
                                            <option value="Yangon">Yangon</option>
                                            <option value="Mandalay">Mandalay</option>
                                            <option value="Magway">Magway</option>
                                            <option value="Magway">Bago</option>
                                            <option value="Magway">Tanintharyi</option>
                                            <option value="Magway">Ayarwaddy</option>
                                            <option value="Magway">Saging</option>
                                            <option value="Magway">Kachin</option>
                                            <option value="Magway">Kayar</option>
                                            <option value="Magway">Kayin</option>
                                            <option value="Magway">Chin</option>
                                            <option value="Magway">Mon</option>
                                            <option value="Magway">Rakine</option>
                                            <option value="Magway">Shan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="delivery_fee" class="field-label">Delivery Fee</label>
                                        <div class="unit-box-inline">
                                            <input type="number" min="0" id="delivery_fee"
                                                name="delivery_fee" class="form-control" value="0"
                                                oninput="recalcOrderTotals()">
                                            <span class="unit-badge">MMK</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="estimated_delivery" class="field-label">Estimated Delivery</label>
                                        <input type="date" id="estimated_delivery" name="estimated_delivery"
                                            class="form-control">
                                    </div>

                                    <!-- Row 3 -->
                                    <div>
                                        <label for="postal_code" class="field-label">Postal Code</label>
                                        <input type="text" id="postal_code" name="postal_code"
                                            class="form-control">
                                    </div>
                                    <div>
                                        <label for="shipping_partner" class="field-label">Shipping Partner</label>
                                        <select id="shipping_partner" name="shipping_partner" class="form-select">
                                            <option value="">Select Partner</option>
                                            <option value="Royal Express">Royal Express</option>
                                            <option value="Ninja Van">Ninja Van</option>
                                            <option value="GLA Fleet">GLA Direct Delivery</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="delivery_status" class="field-label">Delivery Status</label>
                                        <select id="delivery_status" name="delivery_status" class="form-select">
                                            <option value="Out for Delivery" selected>e.g., Out for Delivery</option>
                                            <option value="Packing">Packing</option>
                                            <option value="In Transit">In Transit</option>
                                            <option value="Delivered">Delivered</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- RIGHT COLUMN: PAYMENT INFO + ORDER SUMMARY & TOTALS -->
                    <div class="col-stack">
                        <!-- PAYMENT INFO -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>PAYMENT INFO</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <line x1="18" y1="20" x2="18" y2="10"></line>
                                        <line x1="12" y1="20" x2="12" y2="4"></line>
                                        <line x1="6" y1="20" x2="6" y2="14"></line>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="payment-top-split">
                                    <div>
                                        <label for="payment_method" class="field-label">Payment Method</label>
                                        <select id="payment_method" name="payment_method" class="form-select">
                                            <option value="KBZPay" selected>e.g., WavePay/Kpay/CBPay</option>
                                            <option value="WavePay">WavePay</option>
                                            <option value="KBZPay">KBZPay</option>
                                            <option value="CBPay">CBPay</option>
                                            <option value="COD">Cash on Delivery</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="field-label">Payment Slip Upload</label>
                                        <label for="payment_slip_file" class="slip-upload-btn">
                                            <span id="paymentSlipLabel">Upload Slip</span>
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="17 8 12 3 7 8"></polyline>
                                                <line x1="12" y1="3" x2="12" y2="15">
                                                </line>
                                            </svg>
                                        </label>
                                        <input type="file" id="payment_slip_file" name="payment_slip"
                                            class="hidden-file" accept="image/*" onchange="updateSlipLabel(this)">
                                    </div>
                                </div>

                                <div class="field-group">
                                    <label for="transaction_id" class="field-label">Transaction ID</label>
                                    <div class="input-with-icon">
                                        <input type="text" id="transaction_id" name="transaction_id"
                                            class="form-control" placeholder="Transaction ID">
                                        <span class="right-icon" aria-hidden="true">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <rect x="3" y="3" width="18" height="18" rx="2">
                                                </rect>
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <div class="field-group">
                                    <label class="field-label">Amount Paid</label>
                                    <div class="paid-split-row">
                                        <input type="number" min="0" id="amount_paid_input"
                                            name="amount_paid" class="paid-split-input" placeholder="MMK / USD"
                                            oninput="recalcOrderTotals()">
                                        <span style="color:#64748b;font-size:11px;">/</span>
                                        <input type="text" class="paid-split-input" placeholder="MMK / USD"
                                            readonly>
                                    </div>
                                </div>

                                <div class="field-group">
                                    <label for="payment_status" class="field-label">Payment Status</label>
                                    <select id="payment_status" name="payment_status" class="form-select">
                                        <option value="Paid" selected>e.g., Paid</option>
                                        <option value="Pending Slip">Pending Slip</option>
                                        <option value="Verified">Verified</option>
                                        <option value="Refunded">Refunded</option>
                                    </select>
                                </div>
                            </div>
                        </section>

                        <!-- ORDER SUMMARY & TOTALS -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>ORDER SUMMARY &amp; TOTALS</span>
                            </div>
                            <div class="section-body">
                                <div class="totals-list">
                                    <div class="totals-row">
                                        <span>Subtotal</span>
                                        <strong id="summarySubtotal">0 MMK</strong>
                                    </div>

                                    <div class="totals-row">
                                        <label for="discount_input">Discount</label>
                                        <input type="number" min="0" id="discount_input" name="discount"
                                            class="totals-mini-input" value="0" oninput="recalcOrderTotals()">
                                    </div>

                                    <div class="totals-row">
                                        <span>Shipping Fee</span>
                                        <strong id="summaryShippingFee">0 MMK</strong>
                                    </div>

                                    <div class="totals-row">
                                        <span>Tax</span>
                                        <strong id="summaryTax">0 MMK</strong>
                                    </div>

                                    <div class="totals-row grand-total-row">
                                        <span>Grand Total</span>
                                        <strong id="summaryGrandTotal">0 MMK</strong>
                                    </div>
                                </div>

                                <button type="submit" class="btn-save-order">SAVE ORDER / UPDATE STATUS</button>

                            </div>
                        </section>
                    </div>
                </div>
            </form>

            <!-- ORDER LIST PANEL (When ORDER LIST tab is active) -->
            <div id="orderListPanel" class="order-list-panel">

                <div class="order-list-actions" style="display:flex;justify-content:flex-end;margin-bottom:10px;">
                    <button type="button" class="btn-save-order" onclick="printOrderList()"
                        style="width:auto;padding:8px 16px;">
                        PRINT ORDER LIST
                    </button>
                </div>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Payment</th>
                            <th>Shipping Status</th>
                            <th>Order Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($orders ?? collect()) as $order)
                            <tr style="cursor:pointer;"
                                onclick="loadOrderIntoForm('{{ e($order->order_number ?? 'GLA-ORD-' . $order->id) }}', '{{ e($order->status ?? 'Pending') }}', '{{ e($order->recipient_name ?? '') }}', '{{ e($order->phone ?? '') }}', '{{ e($order->shipping_address ?? '') }}', '{{ e($order->city ?? '') }}', '{{ e($order->payment_method ?? '') }}', '{{ e($order->total_amount ?? 0) }}')"
                                title="Click to load & update status">
                                <td>{{ $order->order_number ?? '#GLA-ORD-' . $order->id }}</td>
                                <td>{{ $order->recipient_name ?? ($order->user->name ?? 'User #' . ($order->user_id ?? '-')) }}
                                </td>
                                <td>{{ $order->payment_method ?? 'Pending' }}
                                    ({{ number_format((float) ($order->total_amount ?? 0)) }} MMK)
                                </td>
                                <td>{{ $order->status ?? 'Pending' }}</td>
                                <td><strong>{{ $order->status ?? 'Pending' }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;">No orders found in database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function printOrderList() {
    if (typeof switchOrderTab === 'function') {
        switchOrderTab('list');
    }
    var panel = document.getElementById('orderListPanel');
    if (panel) {
        panel.style.display = 'block';
    }
    document.body.classList.add('printing-order-list');
    window.print();
    setTimeout(function () {
        document.body.classList.remove('printing-order-list');
    }, 500);
}
    </script>
    <script>
        function loadOrderIntoForm(orderNumber, status, recipientName, phone, shippingAddress, city, paymentMethod,
            totalAmount) {
            var orderIdInput = document.getElementById('order_id');
            if (orderIdInput) {
                orderIdInput.value = orderNumber || '';
            }

            var statusSelect = document.getElementById('order_status');
            if (statusSelect && status) {
                var matched = false;
                for (var i = 0; i < statusSelect.options.length; i++) {
                    if (statusSelect.options[i].value.toLowerCase() === status.toLowerCase()) {
                        statusSelect.selectedIndex = i;
                        matched = true;
                        break;
                    }
                }
                if (!matched) {
                    var opt = document.createElement('option');
                    opt.value = status;
                    opt.text = status;
                    statusSelect.add(opt);
                    statusSelect.value = status;
                }
            }

            var customerInput = document.getElementById('customer_name');
            if (customerInput) {
                customerInput.value = recipientName || '';
            }

            var phoneInput = document.getElementById('contact_number');
            if (phoneInput && phone) {
                phoneInput.value = phone;
            }

            var addrInput = document.getElementById('shipping_address');
            if (addrInput && shippingAddress) {
                addrInput.value = shippingAddress;
            }

            var citySelect = document.getElementById('city_zone');
            if (citySelect && city) {
                citySelect.value = city;
            }

            var paySelect = document.getElementById('payment_method');
            if (paySelect && paymentMethod) {
                for (var k = 0; k < paySelect.options.length; k++) {
                    if (paySelect.options[k].value.toLowerCase() === paymentMethod.toLowerCase()) {
                        paySelect.selectedIndex = k;
                        break;
                    }
                }
            }

            var amountInput = document.getElementById('amount_paid_input');
            if (amountInput && totalAmount && Number(totalAmount) > 0) {
                amountInput.value = totalAmount;
                if (typeof recalcOrderTotals === 'function') {
                    recalcOrderTotals();
                }
            }

            if (typeof switchOrderTab === 'function') {
                switchOrderTab('new');
            }
        }
    </script>

    <script>
        function switchOrderTab(tab) {
            var newBtn = document.getElementById("tabNewOrder");
            var listBtn = document.getElementById("tabOrderList");
            var newPanel = document.getElementById("newOrderFormPanel");
            var listPanel = document.getElementById("orderListPanel");

            if (tab === "list") {
                listBtn.classList.add("active");
                newBtn.classList.remove("active");
                newPanel.style.display = "none";
                listPanel.classList.add("active");
            } else {
                newBtn.classList.add("active");
                listBtn.classList.remove("active");
                newPanel.style.display = "block";
                listPanel.classList.remove("active");
            }
        }

        function updateSlipLabel(input) {
            var lbl = document.getElementById("paymentSlipLabel");
            if (input.files && input.files.length > 0) {
                lbl.textContent = input.files[0].name;
            } else {
                lbl.textContent = "Upload Slip";
            }
        }

        function recalcOrderTotals() {
            var qtyInputs = document.querySelectorAll(".item-qty");
            var lineTotals = document.querySelectorAll(".line-total-val");
            var subtotal = 0;

            for (var i = 0; i < qtyInputs.length; i++) {
                var qty = parseInt(qtyInputs[i].value, 10) || 0;
                var unitPrice = parseInt(qtyInputs[i].getAttribute("data-unit-price"), 10) || 0;
                var lineSum = qty * unitPrice;
                subtotal += lineSum;
                if (lineTotals[i]) {
                    lineTotals[i].value = lineSum > 0 ? lineSum.toLocaleString() : "";
                }
            }

            var discount = parseInt(document.getElementById("discount_input").value, 10) || 0;
            var shippingFee = parseInt(document.getElementById("delivery_fee").value, 10) || 0;
            var tax = 0;
            var grandTotal = Math.max(0, subtotal - discount + shippingFee + tax);
            var paid = parseInt(document.getElementById("amount_paid_input").value, 10) || 0;
            var balance = Math.max(0, grandTotal - paid);

            document.getElementById("summarySubtotal").textContent = subtotal.toLocaleString() + " MMK";
            document.getElementById("summaryShippingFee").textContent = shippingFee.toLocaleString() + " MMK";
            document.getElementById("summaryTax").textContent = tax.toLocaleString() + " MMK";
            document.getElementById("summaryGrandTotal").textContent = grandTotal.toLocaleString() + " MMK";

            document.getElementById("miniTotalAmount").value = grandTotal.toLocaleString() + " MMK";
            document.getElementById("miniAmountPaid").value = paid.toLocaleString() + " MMK";
            document.getElementById("miniRemainingBalance").value = balance.toLocaleString() + " MMK";
        }
    </script>
</body>

</html>
