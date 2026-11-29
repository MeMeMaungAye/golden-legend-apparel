<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLA Admin Dashboard | Categories &amp; Brands Management</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background-color: #061c46;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            padding: 28px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .management-wrapper {
            width: 100%;
            max-width: 1080px;
            position: relative;
        }

        .management-card {
            background-color: #ffffff;
            box-shadow: 10px 10px 0px rgba(255, 255, 255, 0.22);
            overflow: hidden;
        }

        /* Top Dark Navy Header */
        .management-header {
            background-color: #081e47;
            color: #ffffff;
            padding: 15px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .header-title {
            font-size: 13.5px;
            font-weight: 500;
            letter-spacing: 0.9px;
            text-transform: uppercase;
        }

        .header-title span.divider {
            margin: 0 5px;
            opacity: 0.7;
        }

        .back-dash-link {
            font-size: 12px;
            color: #cbd5e1;
            text-decoration: none;
        }

        .back-dash-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Body Two-Column Grid */
        .management-body {
            padding: 28px 30px 34px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 34px;
            align-items: stretch;
        }

        .panel-box {
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            padding: 24px 26px 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .panel-heading {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #1f2937;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            width: 100%;
            height: 36px;
            padding: 0 12px;
            font-size: 12.5px;
            color: #1f2937;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 2px;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #081e47;
        }

        .form-control.auto-slug {
            color: #6b7280;
        }

        .file-box {
            width: 100%;
            height: 62px;
            padding: 0 12px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 2px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: border-color 0.2s ease;
        }

        .file-box.compact {
            height: 36px;
        }

        .file-box:hover {
            border-color: #081e47;
        }

        .file-placeholder-text {
            font-size: 12px;
            color: #4b5563;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hidden-file-input {
            display: none;
        }

        .btn-save {
            margin-top: 14px;
            width: 100%;
            height: 44px;
            background-color: #081e47;
            color: #ffffff;
            border: none;
            border-radius: 2px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-save:hover {
            background-color: #113273;
        }

        .alert-success {
            grid-column: 1 / -1;
            background-color: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            font-size: 12.5px;
            padding: 10px 14px;
            border-radius: 2px;
        }

        .alert-error {
            grid-column: 1 / -1;
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            font-size: 12.5px;
            padding: 10px 14px;
            border-radius: 2px;
        }

        @media (max-width: 860px) {
            .management-body {
                grid-template-columns: 1fr;
                gap: 22px;
                padding: 20px 16px 24px;
            }

            .panel-box {
                padding: 18px 16px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="management-wrapper">
        <div class="management-card">
            <!-- Header Bar -->
            <div class="management-header">
                <h1 class="header-title">
                    GLA ADMIN DASHBOARD <span class="divider">|</span> CATEGORIES &amp; BRANDS MANAGEMENT
                </h1>
                <a href="{{ route('admin.dashboard') }}" class="back-dash-link">&larr; Main Dashboard</a>
            </div>

            <!-- Two-Column Form Body -->
            <div class="management-body">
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

                <!-- Left Form: + ADD NEW CATEGORY -->
                <form action="{{ url('/admin/categories') }}" method="POST" enctype="multipart/form-data" class="panel-box">
                    @csrf

                    <div>
                        <h2 class="panel-heading">+ ADD NEW CATEGORY</h2>

                        <div class="form-group">
                            <label for="category_name" class="form-label">Category Name:</label>
                            <input
                                type="text"
                                id="category_name"
                                name="name"
                                class="form-control"
                                value="{{ old('name', "Men's Outerwear") }}"
                                oninput="generateSlug(this.value, 'category_slug')"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="category_slug" class="form-label">Category Slug (Auto):</label>
                            <input
                                type="text"
                                id="category_slug"
                                name="slug"
                                class="form-control auto-slug"
                                value="{{ old('slug', 'mens-outerwear') }}"
                            >
                        </div>

                        <div class="form-group">
                            <label for="parent_category" class="form-label">Parent Category:</label>
                            <select id="parent_category" name="parent_id" class="form-select">
                                <option value="">Men's Collections ကွန်ရက်</option>
                                <option value="1">Tops &amp; Shirts</option>
                                <option value="2">Bottoms &amp; Trousers</option>
                                <option value="3">Accessories</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="category_image" class="form-label">Category Icon/Image:</label>
                            <label for="category_image" class="file-box">
                                <span id="categoryFileName" class="file-placeholder-text">[ Choose Image File... ]</span>
                            </label>
                            <input
                                type="file"
                                id="category_image"
                                name="image"
                                class="hidden-file-input"
                                accept="image/*"
                                onchange="updateFileLabel(this, 'categoryFileName', '[ Choose Image File... ]')"
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn-save">SAVE CATEGORY</button>
                </form>

                <!-- Right Form: + ADD NEW BRAND -->
                <form action="{{ url('/admin/brands') }}" method="POST" enctype="multipart/form-data" class="panel-box">
                    @csrf

                    <div>
                        <h2 class="panel-heading">+ ADD NEW BRAND</h2>

                        <div class="form-group">
                            <label for="brand_name" class="form-label">Brand Name:</label>
                            <input
                                type="text"
                                id="brand_name"
                                name="name"
                                class="form-control"
                                value="{{ old('name', 'Golden Legend Apparel (GLA)') }}"
                                oninput="generateSlug(this.value, 'brand_slug')"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="brand_slug" class="form-label">Brand Code / Slug:</label>
                            <input
                                type="text"
                                id="brand_slug"
                                name="slug"
                                class="form-control auto-slug"
                                value="{{ old('slug', 'gla-brand') }}"
                            >
                        </div>

                        <div class="form-group">
                            <label for="brand_logo" class="form-label">Brand Logo Upload:</label>
                            <label for="brand_logo" class="file-box compact">
                                <span id="brandFileName" class="file-placeholder-text">[ Upload Logo (gla_logo.png) ]</span>
                            </label>
                            <input
                                type="file"
                                id="brand_logo"
                                name="logo"
                                class="hidden-file-input"
                                accept="image/*"
                                onchange="updateFileLabel(this, 'brandFileName', '[ Upload Logo (gla_logo.png) ]')"
                            >
                        </div>

                        <div class="form-group">
                            <label for="brand_status" class="form-label">Status:</label>
                            <select id="brand_status" name="status" class="form-select">
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active / Published ထုတ်ဝေပြီး</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive / Draft မူကြမ်း</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-save">SAVE BRAND</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function generateSlug(text, targetId) {
            var slugInput = document.getElementById(targetId);
            if (!slugInput) return;
            var slug = text
                .toLowerCase()
                .replace(/['’]/g, '')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
        }

        function updateFileLabel(input, labelId, defaultText) {
            var label = document.getElementById(labelId);
            if (!label) return;
            if (input.files && input.files.length > 0) {
                label.textContent = "[ Selected: " + input.files[0].name + " ]";
            } else {
                label.textContent = defaultText;
            }
        }
    </script>
</body>
</html>