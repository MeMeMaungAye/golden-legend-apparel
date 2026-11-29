<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Account Settings</title>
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
            padding: 22px 18px 42px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .profile-wrapper {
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

        /* Main Card */
        .settings-card {
            background-color: #f3f5f8;
            border-radius: 6px;
            padding: 15px 16px 18px;
            box-shadow: 0 20px 45px rgba(2, 10, 26, 0.45);
        }

        /* 3-Column Master Grid */
        .settings-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.85fr 0.88fr;
            gap: 12px;
            align-items: start;
        }

        .col-stack {
            display: flex;
            flex-direction: column;
            gap: 11px;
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
            height: 25px;
            padding: 0 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .section-body {
            padding: 10px 11px 12px;
        }

        /* Left Profile Top Box */
        .avatar-block {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 12px 10px 14px;
        }

        .avatar-circle {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background-color: #a8abb0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .avatar-caption {
            font-size: 12.5px;
            color: #1e293b;
        }

        /* Checklists */
        .check-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .check-row {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10.5px;
            color: #334155;
            cursor: pointer;
        }

        .check-row input[type="checkbox"] {
            width: 12px;
            height: 12px;
            accent-color: #071e4b;
            flex-shrink: 0;
        }

        /* Security Summary Grid */
        .sec-summary-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 6px 8px;
            font-size: 10.2px;
            color: #1e293b;
            align-items: center;
        }

        .sec-bold {
            font-weight: 700;
            color: #0f172a;
        }

        /* Personal Info Grid */
        .personal-two-col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px 12px;
            margin-bottom: 10px;
        }

        .field-label {
            display: block;
            font-size: 10.5px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 3px;
        }

        .input-with-pencil {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-control,
        .form-select {
            width: 100%;
            height: 27px;
            padding: 0 26px 0 8px;
            font-size: 11px;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            outline: none;
        }

        .form-control.no-pencil,
        .form-select {
            padding-right: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #071e4b;
        }

        .pencil-icon {
            position: absolute;
            right: 7px;
            color: #64748b;
            display: inline-flex;
            pointer-events: none;
        }

        /* 2FA & Preferences Split */
        .tfa-pref-grid {
            display: grid;
            grid-template-columns: 0.92fr 1.35fr;
            gap: 12px;
            align-items: start;
        }

        .tfa-mini-box {
            border: 1px solid #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
        }

        .tfa-mini-header {
            background-color: #071e4b;
            color: #ffffff;
            height: 21px;
            padding: 0 8px;
            display: flex;
            align-items: center;
            font-size: 9.2px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .tfa-mini-body {
            padding: 7px 8px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .tfa-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            font-size: 10px;
            color: #1e293b;
        }

        .on-off-toggle {
            display: inline-flex;
            border: 1px solid #cbd5e1;
            border-radius: 2px;
            overflow: hidden;
            font-size: 9px;
            font-weight: 600;
        }

        .on-off-btn {
            border: none;
            padding: 2px 5px;
            cursor: pointer;
            background-color: #f1f5f9;
            color: #475569;
        }

        .on-off-btn.active {
            background-color: #cbd5e1;
            color: #0f172a;
        }

        .pref-inline-checks {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
        }

        .notif-status-split {
            display: grid;
            grid-template-columns: 1.25fr 0.9fr;
            gap: 10px;
            align-items: start;
        }

        .notif-col-stack {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        /* Account Settings Logs */
        .logs-list {
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 10.5px;
            color: #1e293b;
        }

        /* Right Security Form */
        .security-group {
            margin-bottom: 8px;
        }

        .btn-change-password {
            margin-top: 4px;
            width: 100%;
            height: 28px;
            background-color: #f1f5f9;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            font-size: 10.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-change-password:hover {
            background-color: #e2e8f0;
        }

        .btn-save-changes {
            width: 100%;
            height: 36px;
            background-color: #4a72a8;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background-color 0.2s ease;
        }

        .btn-save-changes:hover {
            background-color: #365a8c;
        }

        @media (max-width: 1040px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 680px) {

            .personal-two-col,
            .tfa-pref-grid,
            .notif-status-split {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="profile-wrapper">
        <!-- Top Header -->
        <div class="page-top-header">
            <h1 class="page-main-title">
                USER DASHBOARD <span class="divider">|</span> ACCOUNT SETTINGS
            </h1>
            <a href="{{ route('user.dashboard') }}" class="back-link">&larr; User Dashboard</a>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST">
            @csrf

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="settings-grid">
                <!-- LEFT COLUMN: AVATAR + RECENT ACTIVITY + SECURITY SUMMARY -->
                <div class="col-stack">
                    <section class="section-box">
                        <div class="avatar-block">
                            <div class="avatar-circle" aria-hidden="true">
                                <svg width="56" height="56" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="12" cy="8" r="4.5"></circle>
                                    <path d="M3 20c0-4.4 4-7.5 9-7.5s9 3.1 9 7.5v1H3v-1z"></path>
                                </svg>
                            </div>
                            <p class="avatar-caption">e.g., Mee Mee Aye</p>
                        </div>
                    </section>

                    <!-- RECENT ACCOUNT ACTIVITY -->
                    <section class="section-box">
                        <div class="section-header">
                            <span>RECENT ACCOUNT ACTIVITY</span>
                            <span aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </span>
                        </div>
                        <div class="section-body">
                            <div class="check-list">
                                <label class="check-row">
                                    <input type="checkbox" name="activity[]" value="profile_info">
                                    <span>Updated Profile Info</span>
                                </label>
                                <label class="check-row">
                                    <input type="checkbox" name="activity[]" value="password">
                                    <span>Changed Password</span>
                                </label>
                                <label class="check-row">
                                    <input type="checkbox" name="activity[]" value="address">
                                    <span>Added Shipping Address</span>
                                </label>
                                <label class="check-row">
                                    <input type="checkbox" name="activity[]" value="2fa">
                                    <span>Completed 2FA setup</span>
                                </label>
                            </div>
                        </div>
                    </section>

                    <!-- ACCOUNT SECURITY SUMMARY -->
                    <section class="section-box">
                        <div class="section-header">
                            <span>ACCOUNT SECURITY SUMMARY</span>
                            <span aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <line x1="8" y1="6" x2="21" y2="6"></line>
                                    <line x1="8" y1="12" x2="21" y2="12"></line>
                                    <line x1="8" y1="18" x2="21" y2="18"></line>
                                </svg>
                            </span>
                        </div>
                        <div class="section-body">
                            <div class="sec-summary-grid">
                                <span>Key Security Settings</span>
                                <span><strong class="sec-bold">351</strong> Security Alerts <strong
                                        class="sec-bold">80</strong></span>

                                <span>Security Score</span>
                                <span><strong class="sec-bold">0</strong> 2FA Status <strong
                                        class="sec-bold">On/Off</strong></span>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- CENTER COLUMN: PERSONAL INFO + ACCOUNT SETTINGS LOGS -->
                <div class="col-stack">
                    <!-- PERSONAL INFO -->
                    <section class="section-box">
                        <div class="section-header">
                            <span>PERSONAL INFO</span>
                            <span aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 20c0-4 3.5-6 8-6s8 2 8 6"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="section-body">
                            <div class="personal-two-col">

                                <div>
                                    <label for="full_name" class="field-label">Full Name</label>
                                    <div class="input-with-pencil">
                                        <input type="text" id="full_name" name="full_name" class="form-control"
                                            value="{{ old('full_name', auth()->user()->name ?? '') }}"
                                            placeholder="Full Name">
                                        <span class="pencil-icon" aria-hidden="true">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label for="email" class="field-label">Email</label>
                                    <div class="input-with-pencil">
                                        <input type="email" id="email" name="email" class="form-control"
                                            value="{{ old('email', auth()->user()->email ?? '') }}"
                                            placeholder="user@email.com">
                                        <span class="pencil-icon" aria-hidden="true">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label for="phone_number" class="field-label">Phone Number</label>
                                    <div class="input-with-pencil">
                                        <input type="text" id="phone_number" name="phone_number"
                                            class="form-control"
                                            value="{{ old('phone_number', auth()->user()->phone ?? '') }}"
                                            placeholder="e.g., 09xxxxxxxxx">
                                        <span class="pencil-icon" aria-hidden="true">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <span class="field-label">Two-Factor Authentication (2FA)</span>
                                    <div
                                        style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding-top:4px;">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <label class="check-row">
                                                <input type="checkbox" name="2fa_methods[]" value="email">
                                                <span>Email</span>
                                            </label>
                                            <label class="check-row">
                                                <input type="checkbox" name="2fa_methods[]" value="sms">
                                                <span>SMS</span>
                                            </label>
                                            <label class="check-row">
                                                <input type="checkbox" name="2fa_methods[]" value="app">
                                                <span>Authenticator App</span>
                                            </label>
                                        </div>
                                        <div class="on-off-toggle">
                                            <button type="button" class="on-off-btn"
                                                onclick="toggleOnOff(this)">On</button>
                                            <button type="button" class="on-off-btn active"
                                                onclick="toggleOnOff(this)">Off</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2FA Mini Box & Notification Preferences -->
                            <div class="tfa-pref-grid">
                                <div class="tfa-mini-box">
                                    <div class="tfa-mini-header">TWO-FACTOR AUTHENTICATION (2FA)</div>
                                    <div class="tfa-mini-body">
                                        <div class="tfa-item-row">
                                            <label class="check-row">
                                                <input type="checkbox" name="tfa_box[]" value="email">
                                                <span>Email</span>
                                            </label>
                                            <div class="on-off-toggle">
                                                <button type="button" class="on-off-btn"
                                                    onclick="toggleOnOff(this)">On</button>
                                                <button type="button" class="on-off-btn active"
                                                    onclick="toggleOnOff(this)">Off</button>
                                            </div>
                                        </div>

                                        <div class="tfa-item-row">
                                            <label class="check-row">
                                                <input type="checkbox" name="tfa_box[]" value="sms">
                                                <span>SMS</span>
                                            </label>
                                            <div class="on-off-toggle">
                                                <button type="button" class="on-off-btn"
                                                    onclick="toggleOnOff(this)">On</button>
                                                <button type="button" class="on-off-btn active"
                                                    onclick="toggleOnOff(this)">Off</button>
                                            </div>
                                        </div>

                                        <div class="tfa-item-row">
                                            <label class="check-row">
                                                <input type="checkbox" name="tfa_box[]" value="app">
                                                <span>Authenticator App</span>
                                            </label>
                                            <div class="on-off-toggle">
                                                <button type="button" class="on-off-btn"
                                                    onclick="toggleOnOff(this)">On</button>
                                                <button type="button" class="on-off-btn active"
                                                    onclick="toggleOnOff(this)">Off</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <span class="field-label">Notification Preferences</span>
                                    <div class="pref-inline-checks">
                                        <label class="check-row">
                                            <input type="checkbox" name="notif_pref[]" value="email" checked>
                                            <span>Email Notifications</span>
                                        </label>
                                        <label class="check-row">
                                            <input type="checkbox" name="notif_pref[]" value="adify">
                                            <span>Adify</span>
                                        </label>
                                    </div>

                                    <div class="notif-status-split">
                                        <div class="notif-col-stack">
                                            <label class="check-row">
                                                <input type="checkbox" name="notif_pref[]" value="in_app" checked>
                                                <span>In-App Alerts</span>
                                            </label>
                                            <label class="check-row">
                                                <input type="checkbox" name="notif_pref[]" value="manage">
                                                <span>Manage</span>
                                            </label>
                                            <label class="check-row">
                                                <input type="checkbox" name="notif_pref[]" value="push" checked>
                                                <span>Push Notifications</span>
                                            </label>
                                            <label class="check-row">
                                                <input type="checkbox" name="notif_pref[]" value="other">
                                                <span>Other</span>
                                            </label>
                                        </div>

                                        <div>
                                            <label for="account_status" class="field-label">Account Status</label>
                                            <select id="account_status" name="account_status" class="form-select">
                                                <option value="Account" selected>Account</option>
                                                <option value="Active">Active</option>
                                                <option value="Inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- ACCOUNT SETTINGS LOGS -->
                    <section class="section-box">
                        <div class="section-header">
                            <span>ACCOUNT SETTINGS LOGS</span>
                            <span aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 20c0-4 3.5-6 8-6s8 2 8 6"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="section-body">
                            <div class="logs-list">
                                <div>Password Change On 117 2021 03:04 PM</div>
                                <div>2FA Status Changed On 117 2021 03:38 PM</div>
                                <div>Profile Updated On 117 2021 01:39 PM</div>
                                <div>Password Change On 117 2021 03:04 PM</div>
                                <div>2FA Status Changed On 117 2021 03:38 PM</div>
                                <div>Profile Updated On 117 2021 01:39 PM</div>
                                <div>Profile Updated On 117 2021 01:39 PM</div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- RIGHT COLUMN: SECURITY + SAVE CHANGES -->
                <div class="col-stack">
                    <section class="section-box">
                        <div class="section-header">
                            <span>SECURITY</span>
                            <span aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="section-body">
                            <div class="security-group">
                                <label for="current_password" class="field-label">Current Password</label>
                                <input type="password" id="current_password" name="current_password"
                                    class="form-control no-pencil" placeholder="Password">
                            </div>

                            <div class="security-group">
                                <label for="new_password" class="field-label">New Password</label>
                                <input type="password" id="new_password" name="new_password"
                                    class="form-control no-pencil" placeholder="Password">
                            </div>

                            <div class="security-group">
                                <label for="confirm_password" class="field-label">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password"
                                    class="form-control no-pencil" placeholder="Password">
                            </div>

                            <button type="button" class="btn-change-password">Change Password</button>
                        </div>
                    </section>

                    <section class="section-box">
                        <div class="section-header">
                            <span>SAVE CHANGES</span>
                        </div>
                        <div class="section-body" style="padding:14px 12px;">
                            <button type="submit" class="btn-save-changes">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M23 4v6h-6"></path>
                                    <path d="M1 20v-6h6"></path>
                                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15">
                                    </path>
                                </svg>
                                <span>SAVE CHANGES</span>
                            </button>
                        </div>
                    </section>
                </div>
            </div>
        </form>
    </div>

    <script>
        function toggleOnOff(btn) {
            var group = btn.parentElement;
            if (!group) return;
            var buttons = group.querySelectorAll(".on-off-btn");
            for (var i = 0; i < buttons.length; i++) {
                buttons[i].classList.remove("active");
            }
            btn.classList.add("active");
        }
    </script>
</body>

</html>
