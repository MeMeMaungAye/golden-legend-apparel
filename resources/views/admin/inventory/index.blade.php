<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Stock &amp; Inventory Management</title>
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
            padding: 26px 20px 44px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .inventory-wrapper {
            width: 100%;
            max-width: 1120px;
        }

        /* Page Title */
        .page-top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-main-title {
            color: #ffffff;
            font-size: 24px;
            font-weight: 500;
            letter-spacing: 0.9px;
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
            height: 34px;
            padding: 0 18px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: none;
            border-radius: 5px 5px 0 0;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.6px;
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
        .inventory-card {
            background-color: #f3f5f8;
            border-radius: 0 6px 6px 6px;
            padding: 18px 20px 22px;
            box-shadow: 0 20px 45px rgba(2, 10, 26, 0.45);
        }

        /* Adjust Mode Extra Bar */
        .adjust-reason-bar {
            display: none;
            background-color: #e2e8f0;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 10px 14px;
            margin-bottom: 14px;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .adjust-reason-bar.visible {
            display: grid;
        }

        /* 3-Column Main Grid */
        .inventory-grid {
            display: grid;
            grid-template-columns: 1.05fr 1.65fr 1fr;
            gap: 14px;
            align-items: start;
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
            height: 28px;
            padding: 0 11px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .section-body {
            padding: 12px 12px 14px;
        }

        .field-group {
            margin-bottom: 10px;
        }

        .field-group:last-child {
            margin-bottom: 0;
        }

        .field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 4px;
        }

        .form-control,
        .form-select {
            width: 100%;
            height: 31px;
            padding: 0 9px;
            font-size: 11.5px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #071e4b;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control.readonly-highlight {
            background-color: #f8fafc;
            font-weight: 600;
            color: #071e4b;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon .form-control {
            padding-right: 30px;
        }

        .right-badge-icon {
            position: absolute;
            right: 8px;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        /* Variant Stock Grid */
        .variant-table-grid {
            display: grid;
            grid-template-columns: 0.9fr 0.85fr 1fr 0.95fr 0.8fr;
            gap: 7px 6px;
            align-items: center;
        }

        .var-head {
            font-size: 10.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 2px;
        }

        .var-head.center {
            text-align: center;
        }

        .var-select,
        .var-input {
            width: 100%;
            height: 27px;
            padding: 0 6px;
            font-size: 11px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
        }

        .var-select.muted-text {
            color: #94a3b8;
        }

        .var-select:focus,
        .var-input:focus {
            border-color: #071e4b;
        }

        .alert-check-cell {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert-check-cell input[type="checkbox"] {
            width: 14px;
            height: 14px;
            accent-color: #071e4b;
            cursor: pointer;
        }

        .variant-actions-row {
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .btn-add-row {
            background-color: #f1f5f9;
            color: #071e4b;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-add-row:hover {
            background-color: #e2e8f0;
        }

        .variant-note-hint {
            font-size: 10.5px;
            color: #64748b;
        }

        /* Low Stock Items Sub-box */
        .low-stock-box {
            margin-top: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            background-color: #ffffff;
        }

        .low-stock-header {
            background-color: #071e4b;
            color: #ffffff;
            height: 24px;
            padding: 0 10px;
            display: flex;
            align-items: center;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .low-stock-list {
            padding: 8px 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .low-stock-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 10.8px;
            color: #334155;
            cursor: pointer;
        }

        .low-stock-item input[type="checkbox"] {
            width: 13px;
            height: 13px;
            accent-color: #071e4b;
            cursor: pointer;
            flex-shrink: 0;
        }

        /* Bottom Action Bar */
        .bottom-submit-row {
            margin-top: 16px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-save-inventory {
            width: 310px;
            max-width: 100%;
            height: 36px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-save-inventory:hover {
            background-color: #1d4ed8;
        }

        .alert-success {
            background-color: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            font-size: 12px;
            padding: 9px 12px;
            border-radius: 4px;
            margin-bottom: 12px;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            font-size: 12px;
            padding: 9px 12px;
            border-radius: 4px;
            margin-bottom: 12px;
        }

        @media (max-width: 980px) {
            .inventory-grid {
                grid-template-columns: 1fr;
            }

            .bottom-submit-row {
                justify-content: stretch;
            }

            .btn-save-inventory {
                width: 100%;
            }
        }

        @media (max-width: 640px) {
            .page-main-title {
                font-size: 17px;
            }

            .adjust-reason-bar {
                grid-template-columns: 1fr;
            }

            .variant-table-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .var-head {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="inventory-wrapper">
        <!-- Header -->
        <div class="page-top-header">
            <h1 class="page-main-title">
                ADMIN DASHBOARD <span class="divider">|</span> STOCK &amp; INVENTORY MANAGEMENT
            </h1>
            <a href="{{ route('admin.dashboard') }}" class="back-link">&larr; Main Dashboard</a>
        </div>

        <!-- Tabs -->
        <div class="mode-tabs">
            <button type="button" id="tabAddStock" class="mode-tab-btn active" onclick="switchStockMode('add')">
                + ADD NEW STOCK
            </button>
            <button type="button" id="tabAdjustStock" class="mode-tab-btn" onclick="switchStockMode('adjust')">
                ADJUST INVENTORY
            </button>
        </div>

        <!-- Main Card -->
        <div class="inventory-card">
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

            <form action="{{ url('/admin/inventory') }}" method="POST">
                @csrf
                <input type="hidden" id="stockModeInput" name="stock_mode" value="add">

                <!-- Extra Row when ADJUST INVENTORY tab is selected -->
                <div id="adjustReasonBar" class="adjust-reason-bar">
                    <div>
                        <label for="adjustment_reason" class="field-label">Adjustment Reason</label>
                        <select id="adjustment_reason" name="adjustment_reason" class="form-select">
                            <option value="stock_count">Physical Stock Count Correction</option>
                            <option value="damaged">Damaged / Defective Apparel</option>
                            <option value="customer_return">Customer Return Restock</option>
                            <option value="transfer">Warehouse Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label for="reference_note" class="field-label">Reference / Voucher Note</label>
                        <input
                            type="text"
                            id="reference_note"
                            name="reference_note"
                            class="form-control"
                            placeholder="e.g., INV-ADJ-2026-01"
                        >
                    </div>
                </div>

                <!-- 3-Column Form Area -->
                <div class="inventory-grid">
                    <!-- Column 1: PRODUCT INFO -->
                    <section class="section-box">
                        <div class="section-header">
                            <span>PRODUCT INFO</span>
                            <span aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </span>
                        </div>
                        <div class="section-body">
                            <div class="field-group">
                                <label for="product_name" class="field-label">Product Name</label>
                                <input
                                    type="text"
                                    id="product_name"
                                    name="product_name"
                                    class="form-control"
                                    placeholder="e.g., Golden Legend Suit"
                                    value="{{ old('product_name') }}"
                                    required
                                >
                            </div>

                            <div class="field-group">
                                <label for="product_sku" class="field-label">Product SKU / Code</label>
                                <input
                                    type="text"
                                    id="product_sku"
                                    name="product_sku"
                                    class="form-control"
                                    placeholder="e.g., GLA-SU-001"
                                    value="{{ old('product_sku') }}"
                                    required
                                >
                            </div>

                            <div class="field-group">
                                <label for="category_id" class="field-label">Category</label>
                                <select id="category_id" name="category_id" class="form-select">
                                    <option value="">Select Category</option>
                                    <option value="1">Men's Suit</option>
                                    <option value="2">Men's Outerwear</option>
                                    <option value="3">Shirts &amp; Polo</option>
                                    <option value="4">Trousers</option>
                                </select>
                            </div>

                            <div class="field-group">
                                <label for="brand_id" class="field-label">Brand</label>
                                <select id="brand_id" name="brand_id" class="form-select">
                                    <option value="">Select Brand</option>
                                    <option value="1">GLA Apparel</option>
                                    <option value="2">Golden Legend Classic</option>
                                    <option value="3">GLA Urban</option>
                                </select>
                            </div>
                        </div>
                    </section>

                    <!-- Column 2: VARIANT STOCK -->
                    <section class="section-box">
                        <div class="section-header">
                            <span>VARIANT STOCK</span>
                            <span aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <polyline points="3 17 9 11 13 15 21 7"></polyline>
                                    <polyline points="17 7 21 7 21 11"></polyline>
                                </svg>
                            </span>
                        </div>
                        <div class="section-body">
                            <div id="variantRowsContainer" class="variant-table-grid">
                                <div class="var-head">Dropdown</div>
                                <div class="var-head">Size</div>
                                <div class="var-head">Color</div>
                                <div class="var-head">Current Stock</div>
                                <div class="var-head center">Low Stock Alert</div>

                                <!-- Row 1 -->
                                <select name="variants[0][group]" class="var-select">
                                    <option value="S" selected>S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                </select>
                                <select name="variants[0][size]" class="var-select">
                                    <option value="S" selected>S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                </select>
                                <select name="variants[0][color]" class="var-select">
                                    <option value="Blue" selected>Blue</option>
                                    <option value="Black">Black</option>
                                    <option value="Navy">Navy</option>
                                    <option value="White">White</option>
                                </select>
                                <input type="number" min="0" name="variants[0][stock]" class="var-input variant-qty-input" oninput="recalculateTotalStock()">
                                <div class="alert-check-cell">
                                    <input type="checkbox" name="variants[0][low_alert]" value="1">
                                </div>

                                <!-- Row 2 -->
                                <select name="variants[1][group]" class="var-select muted-text">
                                    <option value="" selected>S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                </select>
                                <select name="variants[1][size]" class="var-select">
                                    <option value="M" selected>M</option>
                                    <option value="S">S</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                </select>
                                <select name="variants[1][color]" class="var-select">
                                    <option value="Blue" selected>Blue</option>
                                    <option value="Black">Black</option>
                                    <option value="Navy">Navy</option>
                                    <option value="White">White</option>
                                </select>
                                <input type="number" min="0" name="variants[1][stock]" class="var-input variant-qty-input" oninput="recalculateTotalStock()">
                                <div class="alert-check-cell">
                                    <input type="checkbox" name="variants[1][low_alert]" value="1">
                                </div>

                                <!-- Row 3 -->
                                <select name="variants[2][group]" class="var-select">
                                    <option value="M" selected>M</option>
                                    <option value="S">S</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                </select>
                                <select name="variants[2][size]" class="var-select">
                                    <option value="L" selected>L</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="XL">XL</option>
                                </select>
                                <select name="variants[2][color]" class="var-select">
                                    <option value="Blue" selected>Blue</option>
                                    <option value="Black">Black</option>
                                    <option value="Navy">Navy</option>
                                    <option value="White">White</option>
                                </select>
                                <input type="number" min="0" name="variants[2][stock]" class="var-input variant-qty-input" oninput="recalculateTotalStock()">
                                <div class="alert-check-cell">
                                    <input type="checkbox" name="variants[2][low_alert]" value="1">
                                </div>

                                <!-- Row 4 -->
                                <select name="variants[3][group]" class="var-select">
                                    <option value="L" selected>L</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="XL">XL</option>
                                </select>
                                <select name="variants[3][size]" class="var-select">
                                    <option value="L" selected>L</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="XL">XL</option>
                                </select>
                                <select name="variants[3][color]" class="var-select">
                                    <option value="Black" selected>Black</option>
                                    <option value="Blue">Blue</option>
                                    <option value="Navy">Navy</option>
                                    <option value="White">White</option>
                                </select>
                                <input type="number" min="0" name="variants[3][stock]" class="var-input variant-qty-input" oninput="recalculateTotalStock()">
                                <div class="alert-check-cell">
                                    <input type="checkbox" name="variants[3][low_alert]" value="1">
                                </div>

                                <!-- Row 5 -->
                                <select name="variants[4][group]" class="var-select muted-text">
                                    <option value="XL" selected>XL</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                </select>
                                <select name="variants[4][size]" class="var-select muted-text">
                                    <option value="XL" selected>XL</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                </select>
                                <select name="variants[4][color]" class="var-select muted-text">
                                    <option value="Black" selected>Black</option>
                                    <option value="Blue">Blue</option>
                                    <option value="Navy">Navy</option>
                                    <option value="White">White</option>
                                </select>
                                <input type="number" min="0" name="variants[4][stock]" class="var-input variant-qty-input" oninput="recalculateTotalStock()">
                                <div class="alert-check-cell">
                                    <input type="checkbox" name="variants[4][low_alert]" value="1">
                                </div>
                            </div>

                            <div class="variant-actions-row">
                                <button type="button" class="btn-add-row" onclick="addVariantRow()">+ Add Variant Row</button>
                                <span class="variant-note-hint">Auto-sums into Total Stock</span>
                            </div>
                        </div>
                    </section>

                    <!-- Column 3: INVENTORY STATUS -->
                    <section class="section-box">
                        <div class="section-header">
                            <span>INVENTORY STATUS</span>
                            <span aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <line x1="18" y1="20" x2="18" y2="10"></line>
                                    <line x1="12" y1="20" x2="12" y2="4"></line>
                                    <line x1="6" y1="20" x2="6" y2="14"></line>
                                </svg>
                            </span>
                        </div>
                        <div class="section-body">
                            <div class="field-group">
                                <label for="total_stock" class="field-label">Total Stock</label>
                                <input
                                    type="number"
                                    id="total_stock"
                                    name="total_stock"
                                    class="form-control readonly-highlight"
                                    value="{{ old('total_stock', 0) }}"
                                    readonly
                                >
                            </div>

                            <div class="field-group">
                                <label for="reserved_stock" class="field-label">Reserved Stock</label>
                                <div class="input-with-icon">
                                    <input
                                        type="number"
                                        min="0"
                                        id="reserved_stock"
                                        name="reserved_stock"
                                        class="form-control"
                                        value="{{ old('reserved_stock') }}"
                                    >
                                    <span class="right-badge-icon" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            <div class="field-group">
                                <label for="in_transit_stock" class="field-label">In-Transit Stock</label>
                                <div class="input-with-icon">
                                    <input
                                        type="number"
                                        min="0"
                                        id="in_transit_stock"
                                        name="in_transit_stock"
                                        class="form-control"
                                        value="{{ old('in_transit_stock') }}"
                                    >
                                    <span class="right-badge-icon" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            <div class="field-group">
                                <label for="reorder_point" class="field-label">Reorder Point</label>
                                <input
                                    type="number"
                                    min="0"
                                    id="reorder_point"
                                    name="reorder_point"
                                    class="form-control"
                                    value="{{ old('reorder_point') }}"
                                >
                            </div>

                            <!-- LOW STOCK ITEMS -->
                            <div class="low-stock-box">
                                <div class="low-stock-header">LOW STOCK ITEMS</div>
                                <div class="low-stock-list">
                                    <label class="low-stock-item">
                                        <input type="checkbox" name="low_stock_items[]" value="GLA-SU-001">
                                        <span>Low Stock SKU: GLA-SU-001 (Jacket M)</span>
                                    </label>
                                    <label class="low-stock-item">
                                        <input type="checkbox" name="low_stock_items[]" value="GLA-SU-002">
                                        <span>Low Stock SKU: GLA-SU-002 (Pants L)</span>
                                    </label>
                                    <label class="low-stock-item">
                                        <input type="checkbox" name="low_stock_items[]" value="GLA-SU-003">
                                        <span>Low Stock SKU: GLA-SU-003 (Shirt S)</span>
                                    </label>
                                    <label class="low-stock-item">
                                        <input type="checkbox" name="low_stock_items[]" value="GLA-SU-004">
                                        <span>Out of Stock SKU: GLA-SU-004 (Tie)</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Bottom Save Button -->
                <div class="bottom-submit-row">
                    <button type="submit" class="btn-save-inventory">SAVE &amp; UPDATE INVENTORY</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        var variantIndex = 5;

        function switchStockMode(mode) {
            var tabAdd = document.getElementById("tabAddStock");
            var tabAdjust = document.getElementById("tabAdjustStock");
            var reasonBar = document.getElementById("adjustReasonBar");
            var modeInput = document.getElementById("stockModeInput");

            if (mode === "adjust") {
                tabAdjust.classList.add("active");
                tabAdd.classList.remove("active");
                reasonBar.classList.add("visible");
                modeInput.value = "adjust";
            } else {
                tabAdd.classList.add("active");
                tabAdjust.classList.remove("active");
                reasonBar.classList.remove("visible");
                modeInput.value = "add";
            }
        }

        function recalculateTotalStock() {
            var inputs = document.querySelectorAll(".variant-qty-input");
            var sum = 0;
            for (var i = 0; i < inputs.length; i++) {
                var val = parseInt(inputs[i].value, 10);
                if (!isNaN(val) && val > 0) {
                    sum += val;
                }
            }
            document.getElementById("total_stock").value = sum;
        }

        function addVariantRow() {
            var container = document.getElementById("variantRowsContainer");
            var idx = variantIndex++;

            var groupSelect = document.createElement("select");
            groupSelect.name = "variants[" + idx + "][group]";
            groupSelect.className = "var-select";
            groupSelect.innerHTML = '<option value="S">S</option><option value="M">M</option><option value="L">L</option><option value="XL">XL</option>';

            var sizeSelect = document.createElement("select");
            sizeSelect.name = "variants[" + idx + "][size]";
            sizeSelect.className = "var-select";
            sizeSelect.innerHTML = '<option value="S">S</option><option value="M">M</option><option value="L">L</option><option value="XL">XL</option>';

            var colorSelect = document.createElement("select");
            colorSelect.name = "variants[" + idx + "][color]";
            colorSelect.className = "var-select";
            colorSelect.innerHTML = '<option value="Blue">Blue</option><option value="Black">Black</option><option value="Navy">Navy</option><option value="White">White</option>';

            var qtyInput = document.createElement("input");
            qtyInput.type = "number";
            qtyInput.min = "0";
            qtyInput.name = "variants[" + idx + "][stock]";
            qtyInput.className = "var-input variant-qty-input";
            qtyInput.oninput = recalculateTotalStock;

            var checkCell = document.createElement("div");
            checkCell.className = "alert-check-cell";
            checkCell.innerHTML = '<input type="checkbox" name="variants[' + idx + '][low_alert]" value="1">';

            container.appendChild(groupSelect);
            container.appendChild(sizeSelect);
            container.appendChild(colorSelect);
            container.appendChild(qtyInput);
            container.appendChild(checkCell);
        }
    </script>
</body>
</html>