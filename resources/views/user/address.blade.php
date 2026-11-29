<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Add New Address</title>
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
            padding: 36px 20px 48px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .address-wrapper {
            width: 100%;
            max-width: 780px;
        }

        /* Top Page Title */
        .page-top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 24px;
        }

        .page-main-title {
            color: #ffffff;
            font-size: 23px;
            font-weight: 500;
            letter-spacing: 0.9px;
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

        .header-truck-icon {
            display: inline-flex;
            align-items: center;
            color: #ffffff;
            opacity: 0.92;
        }

        .back-link {
            font-size: 12.5px;
            color: #cbd5e1;
            text-decoration: none;
            white-space: nowrap;
        }

        .back-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Main Form Card */
        .address-card {
            max-width: 560px;
            margin: 0 auto;
            background-color: #f3f5f8;
            border-radius: 6px;
            padding: 18px 24px 20px;
            box-shadow: 0 22px 48px rgba(2, 10, 26, 0.48);
        }

        .card-topbar {
            background-color: #071e4b;
            color: #ffffff;
            height: 28px;
            padding: 0 12px;
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .form-rows {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .field-row {
            display: grid;
            grid-template-columns: 145px 1fr;
            gap: 16px;
            align-items: center;
        }

        .field-label {
            font-size: 12.5px;
            font-weight: 500;
            color: #1e293b;
        }

        .form-control {
            width: 100%;
            height: 28px;
            padding: 0 10px;
            font-size: 12px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .form-control.soft-fill {
            background-color: #e2e5ea;
            border-color: #cbd5e1;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #071e4b;
        }

        .phone-input-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .phone-icon-badge {
            width: 24px;
            height: 28px;
            background-color: #e2e5ea;
            border: 1px solid #cbd5e1;
            border-radius: 2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            flex-shrink: 0;
        }

        .card-actions {
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cancel {
            height: 28px;
            padding: 0 14px;
            background-color: #e2e5ea;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-cancel:hover {
            background-color: #cbd5e1;
        }

        .btn-save-address {
            height: 28px;
            padding: 0 14px;
            background-color: #4a72a8;
            color: #ffffff;
            border: 1px solid #3a5d8c;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease;
        }

        .btn-save-address:hover {
            background-color: #365a8c;
        }

        .alert-success {
            background-color: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            font-size: 12px;
            padding: 8px 12px;
            border-radius: 3px;
            margin-bottom: 14px;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            font-size: 12px;
            padding: 8px 12px;
            border-radius: 3px;
            margin-bottom: 14px;
        }

        @media (max-width: 600px) {
            .page-main-title {
                font-size: 17px;
            }

            .address-card {
                padding: 16px 14px 18px;
            }

            .field-row {
                grid-template-columns: 1fr;
                gap: 4px;
            }

            .card-actions {
                justify-content: stretch;
            }

            .btn-cancel,
            .btn-save-address {
                flex: 1;
            }
        }
    </style>
</head>

<body>

    <div class="address-wrapper">
        <!-- Top Header -->
        <div class="page-top-header">
            <h1 class="page-main-title">
                <span>USER DASHBOARD</span>
                <span class="divider">|</span>
                <span>ADD NEW ADDRESS</span>
                <span class="header-truck-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <rect x="1" y="5" width="14" height="11" rx="1"></rect>
                        <path d="M15 9h4l3 3v4h-7V9z"></path>
                        <circle cx="5.5" cy="17.5" r="2"></circle>
                        <circle cx="18.5" cy="17.5" r="2"></circle>
                    </svg>
                </span>
            </h1>
            <a href="{{ route('user.dashboard') }}" class="back-link">&larr; User Dashboard</a>
        </div>

        <!-- Form Card -->
        <div class="address-card">
            <div class="card-topbar">
                <span>ADD NEW ADDRESS</span>
                <span aria-hidden="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <rect x="1" y="6" width="13" height="10" rx="1"></rect>
                        <path d="M14 9h4l3 3v4h-7V9z"></path>
                        <circle cx="5" cy="17.5" r="1.8"></circle>
                        <circle cx="18" cy="17.5" r="1.8"></circle>
                    </svg>
                </span>
            </div>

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

            <form action="{{ route('user.address.store') }}" method="POST">
                @csrf

                <div class="form-rows">
                    <!-- Full Name -->
                    <div class="field-row">
                        <label for="full_name" class="field-label">Full Name</label>
                        <input type="text" id="full_name" name="full_name" class="form-control"
                            value="{{ old('full_name') }}" required>
                    </div>

                    <!-- Phone -->
                    <div class="field-row">
                        <label for="phone" class="field-label">Phone</label>
                        <div class="phone-input-group">
                            <span class="phone-icon-badge" aria-hidden="true">
                                <svg width="11" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <rect x="6" y="2" width="12" height="20" rx="2"></rect>
                                    <line x1="11" y1="18" x2="13" y2="18"></line>
                                </svg>
                            </span>
                            <input type="text" id="phone" name="phone" class="form-control"
                                value="{{ old('phone') }}" required>
                        </div>
                    </div>

                    <!-- Address Line 1 -->
                    <div class="field-row">
                        <label for="address_line_1" class="field-label">Address Line 1</label>
                        <input type="text" id="address_line_1" name="address_line_1" class="form-control soft-fill"
                            value="{{ old('address_line_1') }}" required>
                    </div>

                    <!-- Address Line 2 -->
                    <div class="field-row">
                        <label for="address_line_2" class="field-label">Address Line 2</label>
                        <input type="text" id="address_line_2" name="address_line_2" class="form-control soft-fill"
                            value="{{ old('address_line_2') }}">
                    </div>

                    <!-- City -->
                    <div class="field-row">
                        <label for="city" class="field-label">City</label>
                        <input type="text" id="city" name="city" class="form-control"
                            value="{{ old('city') }}" required>
                    </div>

                    <!-- State/Region -->
                    <div class="field-row">
                        <label for="state_region" class="field-label">State/Region</label>
                        <input type="text" id="state_region" name="state_region" class="form-control soft-fill"
                            value="{{ old('state_region') }}">
                    </div>

                    <!-- Postal Code -->
                    <div class="field-row">
                        <label for="postal_code" class="field-label">Postal Code</label>
                        <input type="text" id="postal_code" name="postal_code" class="form-control soft-fill"
                            value="{{ old('postal_code') }}">
                    </div>
                </div>

                <div class="card-actions">
                    <a href="{{ route('user.dashboard') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-save-address">Save Address</button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>
