<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Product Management</title>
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
            padding: 28px 20px 44px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .product-wrapper {
            width: 100%;
            max-width: 960px;
        }

        /* Top Page Title */
        .page-top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
        }

        .page-main-title {
            color: #ffffff;
            font-size: 24px;
            font-weight: 500;
            letter-spacing: 1px;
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

        /* Top Mode Tabs */
        .mode-tabs {
            display: flex;
            align-items: center;
            gap: 10px;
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
            font-size: 11.5px;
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

        /* Main Card Container */
        .product-card {
            background-color: #f3f5f8;
            border-radius: 0 6px 6px 6px;
            padding: 20px 22px 24px;
            box-shadow: 0 20px 45px rgba(2, 10, 26, 0.45);
        }

        .edit-product-banner {
            display: none;
            background-color: #e2e8f0;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 10px 14px;
            margin-bottom: 16px;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 12.5px;
            color: #0f172a;
        }

        .edit-product-banner.visible {
            display: flex;
        }

        .edit-product-select {
            height: 32px;
            padding: 0 10px;
            font-size: 12px;
            border: 1px solid #94a3b8;
            border-radius: 3px;
            background-color: #ffffff;
            color: #0f172a;
            min-width: 240px;
        }

        /* 2-Column Main Grid */
        .form-columns {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            align-items: start;
        }

        .col-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Section Block */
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
            padding: 0 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }

        .section-body {
            padding: 12px 14px 14px;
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
        .form-textarea,
        .form-select {
            width: 100%;
            height: 32px;
            padding: 0 10px;
            font-size: 12px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .form-control:focus,
        .form-textarea:focus,
        .form-select:focus {
            border-color: #071e4b;
        }

        .form-control::placeholder,
        .form-textarea::placeholder {
            color: #94a3b8;
        }

        .form-textarea {
            height: 64px;
            padding: 8px 10px;
            resize: vertical;
        }

        /* Pricing Input with Right Icon */
        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon .form-control {
            padding-right: 32px;
        }

        .right-badge-icon {
            position: absolute;
            right: 9px;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        /* Media Dropzone */
        .upload-dropzone {
            border: 1px dashed #cbd5e1;
            border-radius: 4px;
            background-color: #f8fafc;
            min-height: 158px;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .upload-dropzone:hover,
        .upload-dropzone.dragover {
            border-color: #071e4b;
            background-color: #eff6ff;
        }

        .upload-icon-box {
            color: #64748b;
            margin-bottom: 8px;
        }

        .upload-hint-text {
            font-size: 11.5px;
            color: #475569;
        }

        .selected-files-text {
            margin-top: 6px;
            font-size: 11px;
            font-weight: 500;
            color: #071e4b;
            word-break: break-word;
        }

        .hidden-file-input {
            display: none;
        }

        /* Variants 3-Column Grid */
        .variants-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1.15fr;
            gap: 8px 10px;
            align-items: center;
        }

        .variant-col-head {
            font-size: 11px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 2px;
        }

        .variant-select,
        .variant-input {
            width: 100%;
            height: 28px;
            padding: 0 7px;
            font-size: 11.5px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
        }

        .variant-select:focus,
        .variant-input:focus {
            border-color: #071e4b;
        }

        /* Category & Brand Row */
        .cat-brand-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        /* Bottom Submit Button */
        .submit-bar {
            margin-top: 18px;
        }

        .btn-save-product {
            width: 100%;
            height: 40px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-save-product:hover {
            background-color: #1d4ed8;
        }

        .alert-success {
            background-color: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            font-size: 12px;
            padding: 9px 12px;
            border-radius: 4px;
            margin-bottom: 14px;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            font-size: 12px;
            padding: 9px 12px;
            border-radius: 4px;
            margin-bottom: 14px;
        }

        @media (max-width: 820px) {
            .form-columns {
                grid-template-columns: 1fr;
            }

            .page-main-title {
                font-size: 18px;
            }

            .edit-product-banner {
                flex-direction: column;
                align-items: stretch;
            }

            .edit-product-select {
                min-width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="product-wrapper">
        <!-- Header -->
        <div class="page-top-header">
            <h1 class="page-main-title">
                ADMIN DASHBOARD <span class="divider">|</span> PRODUCT MANAGEMENT
            </h1>
            <a href="{{ route('admin.dashboard') }}" class="back-link">&larr; Main Dashboard</a>
        </div>

        <!-- Mode Tabs -->
        <div class="mode-tabs">
            <button type="button" id="tabAdd" class="mode-tab-btn active" onclick="switchProductMode('add')">
                + ADD NEW PRODUCT
            </button>
            <button type="button" id="tabEdit" class="mode-tab-btn" onclick="switchProductMode('edit')">
                EDIT EXISTING PRODUCT
            </button>
        </div>

        <!-- Main Card -->
        <div class="product-card">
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

            <!-- Optional Edit Product Selector Bar -->
            <div id="editProductBanner" class="edit-product-banner">
                <span>Select product to edit:</span>
                <select id="existingProductSelect" name="existing_product_id" class="edit-product-select"
                    onchange="fillSampleEditData(this.value)">
                    <option value="">-- Choose Existing Product --</option>
                    <option value="GLA-SU-001">GLA-SU-001 — Golden Legend Suit</option>
                    <option value="GLA-SH-014">GLA-SH-014 — Classic Linen Shirt</option>
                    <option value="GLA-JK-009">GLA-JK-009 — Tailored Bomber Jacket</option>
                </select>
            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="formModeInput" name="mode" value="create">

                <div class="form-columns">
                    <!-- LEFT COLUMN: BASIC INFO + MEDIA -->
                    <div class="col-stack">
                        <!-- BASIC INFO -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>BASIC INFO</span>
                            </div>
                            <div class="section-body">
                                <div class="field-group">
                                    <label for="product_name" class="field-label">Product Name</label>
                                    <input type="text" id="product_name" name="name" class="form-control"
                                        placeholder="e.g., Golden Legend Suit" value="{{ old('name') }}" required>
                                </div>

                                <div class="field-group">
                                    <label for="product_sku" class="field-label">Product SKU</label>
                                    <input type="text" id="product_sku" name="sku" class="form-control"
                                        placeholder="e.g., GLA-SU-001" value="{{ old('sku') }}" required>
                                </div>

                                <div class="field-group">
                                    <label for="description" class="field-label">Description</label>
                                    <textarea id="description" name="description" class="form-textarea" placeholder="Description">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </section>

                        <!-- MEDIA -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>MEDIA</span>
                                <span aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                        <polyline points="21 15 16 10 5 21"></polyline>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <label for="product_images" class="field-label">Upload Images</label>
                                <label for="product_images" id="uploadDropzone" class="upload-dropzone"
                                    ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)"
                                    ondrop="handleDrop(event)">
                                    <span class="upload-icon-box" aria-hidden="true">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.7">
                                            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                        </svg>
                                    </span>
                                    <span class="upload-hint-text">[ Drag &amp; drop, or click to upload. ]</span>
                                    <span id="selectedImagesText" class="selected-files-text"></span>
                                </label>
                                <input type="file" id="product_images" name="images[]" class="hidden-file-input"
                                    accept="image/*" multiple onchange="displaySelectedImages(this.files)">
                            </div>
                        </section>
                    </div>

                    <!-- RIGHT COLUMN: PRICING + VARIANTS + CATEGORY & BRAND -->
                    <div class="col-stack">
                        <!-- PRICING -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>PRICING</span>
                            </div>
                            <div class="section-body">
                                <div class="field-group">
                                    <label for="regular_price" class="field-label">Regular Price</label>
                                    <div class="input-with-icon">
                                        <input type="text" id="regular_price" name="regular_price"
                                            class="form-control" placeholder="e.g., 85,000 MMK"
                                            value="{{ old('regular_price') }}" required>
                                        <span class="right-badge-icon" aria-hidden="true">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path d="M17 6.5a6.5 6.5 0 0 0-11 4.5v2a6.5 6.5 0 0 0 11 4.5"></path>
                                                <line x1="3" y1="10.5" x2="13" y2="10.5">
                                                </line>
                                                <line x1="3" y1="13.5" x2="13" y2="13.5">
                                                </line>
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <div class="field-group">
                                    <label for="sale_price" class="field-label">Sale Price</label>
                                    <input type="text" id="sale_price" name="sale_price" class="form-control"
                                        placeholder="e.g., 75,000 MMK" value="{{ old('sale_price') }}">
                                </div>
                            </div>
                        </section>

                        <!-- VARIANTS -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>VARIANTS</span>
                            </div>
                            <div class="section-body">
                                <div class="variants-grid">
                                    <div class="variant-col-head">Size</div>
                                    <div class="variant-col-head">Color</div>
                                    <div class="variant-col-head">SKU / Quantity</div>

                                    <!-- Row 1 -->
                                    <select name="variants[0][size]" class="variant-select">
                                        <option value="S" selected>S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                        <option value="XL">XL</option>
                                    </select>
                                    <select name="variants[0][color]" class="variant-select">
                                        <option value="M" selected>M</option>
                                        <option value="Navy">Navy</option>
                                        <option value="Black">Black</option>
                                        <option value="Charcoal">Charcoal</option>
                                    </select>
                                    <input type="text" name="variants[0][sku_qty]" class="variant-input"
                                        placeholder="">

                                    <!-- Row 2 -->
                                    <select name="variants[1][size]" class="variant-select">
                                        <option value="L" selected>L</option>
                                        <option value="S">S</option>
                                        <option value="M">M</option>
                                        <option value="XL">XL</option>
                                    </select>
                                    <select name="variants[1][color]" class="variant-select">
                                        <option value="L" selected>L</option>
                                        <option value="Navy">Navy</option>
                                        <option value="Black">Black</option>
                                        <option value="White">White</option>
                                    </select>
                                    <input type="text" name="variants[1][sku_qty]" class="variant-input"
                                        placeholder="">

                                    <!-- Row 3 -->
                                    <select name="variants[2][size]" class="variant-select">
                                        <option value="XL" selected>XL</option>
                                        <option value="S">S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                    </select>
                                    <select name="variants[2][color]" class="variant-select">
                                        <option value="XL" selected>XL</option>
                                        <option value="Navy">Navy</option>
                                        <option value="Black">Black</option>
                                        <option value="Beige">Beige</option>
                                    </select>
                                    <input type="text" name="variants[2][sku_qty]" class="variant-input"
                                        placeholder="">
                                </div>
                            </div>
                        </section>

                        <!-- CATEGORY & BRAND -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>CATEGORY &amp; BRAND</span>
                            </div>
                            <div class="section-body">
                                <div class="cat-brand-grid">
                                    <div>
                                        <label for="category_id" class="field-label">Category</label>
                                        <select id="category_id" name="category_id" class="form-select">
                                            <option value="">e.g., Men's Suit</option>
                                            <option value="1">Men's Suit</option>
                                            <option value="2">Men's Outerwear</option>
                                            <option value="3">Shirts &amp; Polo</option>
                                            <option value="4">Trousers</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="brand_id" class="field-label">Brand</label>
                                        <select id="brand_id" name="brand_id" class="form-select">
                                            <option value="">e.g., GLA Apparel</option>
                                            <option value="1">GLA Apparel</option>
                                            <option value="2">Golden Legend Classic</option>
                                            <option value="3">GLA Urban</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <!-- Bottom Submit Button -->
                <div class="submit-bar">
                    <button type="submit" class="btn-save-product">SAVE PRODUCT / UPDATE</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchProductMode(mode) {
            var tabAdd = document.getElementById("tabAdd");
            var tabEdit = document.getElementById("tabEdit");
            var banner = document.getElementById("editProductBanner");
            var modeInput = document.getElementById("formModeInput");

            if (mode === "edit") {
                tabEdit.classList.add("active");
                tabAdd.classList.remove("active");
                banner.classList.add("visible");
                modeInput.value = "update";
            } else {
                tabAdd.classList.add("active");
                tabEdit.classList.remove("active");
                banner.classList.remove("visible");
                modeInput.value = "create";
            }
        }

        function fillSampleEditData(sku) {
            if (sku === "GLA-SU-001") {
                document.getElementById("product_name").value = "Golden Legend Suit";
                document.getElementById("product_sku").value = "GLA-SU-001";
                document.getElementById("regular_price").value = "85,000 MMK";
                document.getElementById("sale_price").value = "75,000 MMK";
            } else if (sku === "GLA-SH-014") {
                document.getElementById("product_name").value = "Classic Linen Shirt";
                document.getElementById("product_sku").value = "GLA-SH-014";
                document.getElementById("regular_price").value = "42,000 MMK";
                document.getElementById("sale_price").value = "38,000 MMK";
            } else if (sku === "GLA-JK-009") {
                document.getElementById("product_name").value = "Tailored Bomber Jacket";
                document.getElementById("product_sku").value = "GLA-JK-009";
                document.getElementById("regular_price").value = "68,000 MMK";
                document.getElementById("sale_price").value = "60,000 MMK";
            }
        }

        function handleDragOver(event) {
            event.preventDefault();
            document.getElementById("uploadDropzone").classList.add("dragover");
        }

        function handleDragLeave(event) {
            event.preventDefault();
            document.getElementById("uploadDropzone").classList.remove("dragover");
        }

        function handleDrop(event) {
            event.preventDefault();
            document.getElementById("uploadDropzone").classList.remove("dragover");
            var fileInput = document.getElementById("product_images");
            if (event.dataTransfer.files && event.dataTransfer.files.length > 0) {
                fileInput.files = event.dataTransfer.files;
                displaySelectedImages(event.dataTransfer.files);
            }
        }

        function displaySelectedImages(files) {
            var textEl = document.getElementById("selectedImagesText");
            if (!files || files.length === 0) {
                textEl.textContent = "";
                return;
            }
            var names = [];
            for (var i = 0; i < files.length; i++) {
                names.push(files[i].name);
            }
            textEl.textContent = "Selected (" + files.length + "): " + names.join(", ");
        }
    </script>
</body>

</html>
