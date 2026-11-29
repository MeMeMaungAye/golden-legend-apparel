<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Customer &amp; User Management</title>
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

        .users-admin-wrapper {
            width: 100%;
            max-width: 1200px;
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
        .users-card {
            background-color: #f3f5f8;
            border-radius: 0 6px 6px 6px;
            padding: 15px 16px 18px;
            box-shadow: 0 20px 45px rgba(2, 10, 26, 0.45);
        }

        /* 3-Column Master Grid */
        .users-grid {
            display: grid;
            grid-template-columns: 0.92fr 1.65fr 0.96fr;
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
            padding: 9px 10px 11px;
        }

        .two-col-mini {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 8px;
        }

        .field-label {
            display: block;
            font-size: 10.5px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 3px;
        }

        .form-control,
        .form-select {
            width: 100%;
            height: 27px;
            padding: 0 7px;
            font-size: 10.8px;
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

        .full-field-group {
            margin-bottom: 8px;
        }

        /* Checklist items in Left Column */
        .check-list-stack {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .check-row {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            color: #334155;
            cursor: pointer;
        }

        .check-row input[type="checkbox"] {
            width: 12px;
            height: 12px;
            accent-color: #071e4b;
            flex-shrink: 0;
        }

        /* Detailed User / Staff Info */
        .staff-top-row {
            display: grid;
            grid-template-columns: 0.95fr 1.15fr auto;
            gap: 8px;
            align-items: end;
            margin-bottom: 8px;
        }

        .mini-avatar-group {
            display: flex;
            align-items: center;
            gap: 5px;
            padding-bottom: 3px;
            color: #64748b;
        }

        .dept-role-grid {
            display: grid;
            grid-template-columns: 0.95fr 0.95fr 1.15fr;
            gap: 8px;
            align-items: start;
            margin-bottom: 8px;
        }

        .listbox-style {
            width: 100%;
            height: 62px;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            background-color: #ffffff;
            padding: 4px 6px;
            font-size: 10.5px;
            color: #1e293b;
            outline: none;
        }

        .listbox-style option {
            padding: 2px 4px;
            border-radius: 2px;
        }

        .listbox-style option:checked {
            background-color: #e2e8f0;
            color: #0f172a;
        }

        /* Access Permissions & Account Status */
        .perms-status-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 0.95fr;
            gap: 8px;
            align-items: start;
        }

        .perms-col {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding-top: 14px;
        }

        .status-col {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        /* Staff Logs */
        .logs-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 10.2px;
            color: #334155;
        }

        /* Right Column Charts */
        .chart-label-title {
            font-size: 10.5px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .chart-visual-row {
            display: grid;
            grid-template-columns: 1.25fr 0.85fr;
            gap: 6px;
            align-items: center;
            margin-bottom: 8px;
        }

        /* Account Controls & Security */
        .security-rows {
            display: flex;
            flex-direction: column;
            gap: 7px;
            font-size: 10.5px;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .security-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .security-num {
            font-weight: 700;
            color: #0f172a;
            font-size: 11px;
        }

        .btn-save-roles {
            width: 100%;
            height: 32px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 3px;
            font-size: 9.8px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-save-roles:hover {
            background-color: #1d4ed8;
        }

        /* View All Accounts Tab Table */
        .all-accounts-panel {
            display: none;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 14px;
        }

        .all-accounts-panel.active {
            display: block;
        }

        .accounts-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            color: #1e293b;
        }

        .accounts-table th,
        .accounts-table td {
            padding: 9px 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        .accounts-table th {
            background-color: #071e4b;
            color: #ffffff;
            font-size: 11px;
            text-transform: uppercase;
        }

        @media (max-width: 1040px) {
            .users-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 680px) {
            .two-col-mini,
            .staff-top-row,
            .dept-role-grid,
            .perms-status-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="users-admin-wrapper">
        <!-- Header -->
        <div class="page-top-header">
            <h1 class="page-main-title">
                ADMIN DASHBOARD <span class="divider">|</span> CUSTOMER &amp; USER MANAGEMENT
            </h1>
            <a href="{{ route('admin.dashboard') }}" class="back-link">&larr; Main Dashboard</a>
        </div>

        <!-- Tabs -->
        <div class="mode-tabs">
            <button type="button" id="tabNewUser" class="mode-tab-btn active" onclick="switchUserTab('new')">
                + NEW USER / CUSTOMER
            </button>
            <button type="button" id="tabAllAccounts" class="mode-tab-btn" onclick="switchUserTab('list')">
                VIEW ALL ACCOUNTS
            </button>
        </div>

        <!-- Main Card -->
        <div class="users-card">
            <form id="userManagementFormPanel" action="{{ url('/admin/users') }}" method="POST">
                @csrf

                <div class="users-grid">
                    <!-- LEFT COLUMN: CUSTOMER INFO + RECENT ACTIVITY + ORDER HISTORY -->
                    <div class="col-stack">
                        <!-- CUSTOMER INFO -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>CUSTOMER INFO</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                        <path d="M22 6l-10 7L2 6"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="two-col-mini">
                                    <div>
                                        <label for="customer_name" class="field-label">Customer Name</label>
                                        <input type="text" id="customer_name" name="customer_name" class="form-control" placeholder="e.g., Mee Mee Aye">
                                    </div>
                                    <div>
                                        <label for="customer_email" class="field-label">Email</label>
                                        <input type="email" id="customer_email" name="email" class="form-control">
                                    </div>
                                </div>

                                <div class="full-field-group">
                                    <label for="phone_number" class="field-label">Phone Number</label>
                                    <input type="text" id="phone_number" name="phone" class="form-control">
                                </div>

                                <div class="two-col-mini" style="margin-bottom:0;">
                                    <div>
                                        <label for="join_date" class="field-label">Join Date</label>
                                        <input type="date" id="join_date" name="join_date" class="form-control">
                                    </div>
                                    <div>
                                        <label for="customer_status" class="field-label">Status</label>
                                        <select id="customer_status" name="status" class="form-select">
                                            <option value="Active" selected>Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- RECENT CUSTOMER ACTIVITY -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>RECENT CUSTOMER ACTIVITY</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="check-list-stack">
                                    <label class="check-row">
                                        <input type="checkbox" name="recent_activity[]" value="joined">
                                        <span>Joined via email (image_1.png style)</span>
                                    </label>
                                    <label class="check-row">
                                        <input type="checkbox" name="recent_activity[]" value="order_1">
                                        <span>Placed order #GLA-ORD-12345 (&lt;IMAGE)</span>
                                    </label>
                                    <label class="check-row">
                                        <input type="checkbox" name="recent_activity[]" value="order_2">
                                        <span>Placed order #GLA-ORD-12345 (&lt;IMAGE)</span>
                                    </label>
                                    <label class="check-row">
                                        <input type="checkbox" name="recent_activity[]" value="address">
                                        <span>Updated delivery address</span>
                                    </label>
                                </div>
                            </div>
                        </section>

                        <!-- CUSTOMER ORDER HISTORY -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>CUSTOMER ORDER HISTORY</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <line x1="8" y1="6" x2="21" y2="6"></line>
                                        <line x1="8" y1="12" x2="21" y2="12"></line>
                                        <line x1="8" y1="18" x2="21" y2="18"></line>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="check-list-stack">
                                    <label class="check-row">
                                        <input type="checkbox" name="order_history[]" value="GLA-ORD-12345">
                                        <span>#GLA-ORD-12345 (&lt;IMAGE style details)</span>
                                    </label>
                                    <label class="check-row">
                                        <input type="checkbox" name="order_history[]" value="GLA-ORD-09876">
                                        <span>#GLA-ORD-09876 (&lt;IMAGE style details)</span>
                                    </label>
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- CENTER COLUMN: DETAILED USER / STAFF INFO + STAFF LOGS / ACTIVITY -->
                    <div class="col-stack">
                        <!-- DETAILED USER / STAFF INFO -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>DETAILED USER / STAFF INFO</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="staff-top-row">
                                    <div>
                                        <label for="user_id_code" class="field-label">User ID</label>
                                        <input type="text" id="user_id_code" name="user_id_code" class="form-control" placeholder="e.g., #GLA-USR-101">
                                    </div>
                                    <div>
                                        <label for="full_name" class="field-label">Full Name</label>
                                        <input type="text" id="full_name" name="full_name" class="form-control">
                                    </div>
                                    <div class="mini-avatar-group" aria-hidden="true">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="8" r="4"></circle>
                                            <path d="M4 20c0-4 3.5-6 8-6s8 2 8 6"></path>
                                        </svg>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="9" cy="8" r="3"></circle>
                                            <circle cx="17" cy="9" r="2.5"></circle>
                                            <path d="M2 20c0-3.3 3-5 7-5s7 1.7 7 5"></path>
                                        </svg>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                                            <circle cx="12" cy="10" r="2.5"></circle>
                                            <path d="M7 18c0-2.2 2.2-3.5 5-3.5s5 1.3 5 3.5"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="dept-role-grid">
                                    <div>
                                        <label for="department_select" class="field-label">Department</label>
                                        <select id="department_select" name="department" class="form-select" style="margin-bottom:5px;">
                                            <option value="Admin" selected>Admin</option>
                                            <option value="Staff">Staff</option>
                                            <option value="Customer Service">Customer Service</option>
                                        </select>
                                        <select class="listbox-style" size="3" onchange="document.getElementById('department_select').value = this.value">
                                            <option value="Admin" selected>Admin</option>
                                            <option value="Staff">Staff</option>
                                            <option value="Customer Service">Customer Service</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="position_role_select" class="field-label">Position/Role</label>
                                        <select id="position_role_select" name="role" class="form-select" style="margin-bottom:5px;">
                                            <option value="user" selected>User / Customer</option>
                                            <option value="admin">Admin</option>
                                            <option value="staff">Staff</option>
                                        </select>
                                        <select class="listbox-style" size="3" onchange="document.getElementById('position_role_select').value = this.value">
                                            <option value="user">User / Customer</option>
                                            <option value="admin">Admin</option>
                                            <option value="staff">Staff</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="role_summary" class="field-label">Position/Role</label>
                                        <select id="role_summary" name="role_summary" class="form-select">
                                            <option value="Manager, Clerk, Super Admin" selected>Manager, Clerk, Super Admin</option>
                                            <option value="Manager">Manager</option>
                                            <option value="Clerk">Clerk</option>
                                            <option value="Super Admin">Super Admin</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="perms-status-grid">
                                    <div>
                                        <span class="field-label">Access Permissions</span>
                                        <div class="check-list-stack" style="margin-top:6px;">
                                            <label class="check-row">
                                                <input type="checkbox" name="permissions[]" value="view_products">
                                                <span>View Products</span>
                                            </label>
                                            <label class="check-row">
                                                <input type="checkbox" name="permissions[]" value="view_payments">
                                                <span>View Payments</span>
                                            </label>
                                            <label class="check-row">
                                                <input type="checkbox" name="permissions[]" value="manage_users">
                                                <span>Manage Users</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="perms-col">
                                        <label class="check-row">
                                            <input type="checkbox" name="permissions[]" value="edit_orders">
                                            <span>Edit Orders</span>
                                        </label>
                                        <label class="check-row">
                                            <input type="checkbox" name="permissions[]" value="manage_edit">
                                            <span>Manage Edit</span>
                                        </label>
                                        <label class="check-row">
                                            <input type="checkbox" name="permissions[]" value="manage_users_2">
                                            <span>Manage Users</span>
                                        </label>
                                    </div>

                                    <div class="status-col">
                                        <label for="account_status_lbl" class="field-label">Account Status</label>
                                        <input type="text" id="account_status_lbl" class="form-control" value="Account" readonly style="margin-bottom:4px;">
                                        <select id="account_status_select" name="account_status" class="form-select">
                                            <option value="Active" selected>Active</option>
                                            <option value="Suspended">Suspended</option>
                                            <option value="Pending">Pending</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- STAFF LOGS / ACTIVITY -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>STAFF LOGS / ACTIVITY</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="8" r="4"></circle>
                                        <path d="M4 20c0-4 3.5-6 8-6s8 2 8 6"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="logs-list">
                                    <div>Recent Login: On 117 2021 03:04 PM</div>
                                    <div>Recent Login: On 117 2021 03:38 PM</div>
                                    <div>Recent Login: On 117 2021 01:39 PM</div>
                                    <div>Recent Login: On 117 2021 01:03 AM</div>
                                    <div>Recent Login: On 117 2021 01:38 PM</div>
                                    <div>Recent Login: On 117 2021 01:37 AM</div>
                                    <div>Recent Login: On 117 2021 13:03 PM</div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- RIGHT COLUMN: USER ANALYSIS & ROLE + ACCOUNT CONTROLS & SECURITY -->
                    <div class="col-stack">
                        <!-- USER ANALYSIS & ROLE -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>USER ANALYSIS &amp; ROLE</span>
                                <span aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <line x1="18" y1="20" x2="18" y2="10"></line>
                                        <line x1="12" y1="20" x2="12" y2="4"></line>
                                        <line x1="6" y1="20" x2="6" y2="14"></line>
                                    </svg>
                                </span>
                            </div>
                            <div class="section-body">
                                <div class="chart-label-title">User Demographics</div>
                                <div class="chart-visual-row">
                                    <!-- Bar Chart SVG -->
                                    <svg viewBox="0 0 140 72" width="100%" height="72" aria-label="User Demographics Bar Chart">
                                        <line x1="20" y1="8" x2="20" y2="58" stroke="#cbd5e1" stroke-width="1"></line>
                                        <line x1="20" y1="58" x2="135" y2="58" stroke="#cbd5e1" stroke-width="1"></line>
                                        <rect x="30" y="24" width="14" height="34" fill="#1e3a8a"></rect>
                                        <rect x="52" y="14" width="14" height="44" fill="#071e4b"></rect>
                                        <rect x="74" y="34" width="14" height="24" fill="#2563eb"></rect>
                                        <rect x="96" y="42" width="14" height="16" fill="#64748b"></rect>
                                        <text x="37" y="68" font-size="6" fill="#64748b" text-anchor="middle">Active</text>
                                        <text x="59" y="68" font-size="6" fill="#64748b" text-anchor="middle">Member</text>
                                        <text x="81" y="68" font-size="6" fill="#64748b" text-anchor="middle">New</text>
                                        <text x="103" y="68" font-size="6" fill="#64748b" text-anchor="middle">VIP</text>
                                    </svg>

                                    <!-- Pie Chart SVG -->
                                    <svg viewBox="0 0 70 70" width="66" height="66" aria-label="Role Pie Chart">
                                        <circle cx="35" cy="35" r="26" fill="#2563eb"></circle>
                                        <path d="M35 35 L35 9 A26 26 0 0 1 59 26 Z" fill="#071e4b"></path>
                                        <path d="M35 35 L59 26 A26 26 0 0 1 48 57 Z" fill="#64748b"></path>
                                    </svg>
                                </div>

                                <div class="chart-label-title">Role Breakdown</div>
                                <svg viewBox="0 0 180 68" width="100%" height="68" aria-label="Role Breakdown Chart">
                                    <line x1="22" y1="8" x2="22" y2="54" stroke="#cbd5e1" stroke-width="1"></line>
                                    <line x1="22" y1="54" x2="174" y2="54" stroke="#cbd5e1" stroke-width="1"></line>
                                    <rect x="30" y="14" width="14" height="40" fill="#071e4b"></rect>
                                    <rect x="52" y="28" width="14" height="26" fill="#1e3a8a"></rect>
                                    <rect x="74" y="34" width="14" height="20" fill="#2563eb"></rect>
                                    <rect x="96" y="42" width="14" height="12" fill="#475569"></rect>
                                    <rect x="118" y="46" width="14" height="8" fill="#64748b"></rect>
                                    <rect x="140" y="49" width="14" height="5" fill="#94a3b8"></rect>
                                    <text x="37" y="63" font-size="5.5" fill="#64748b" text-anchor="middle">Admin</text>
                                    <text x="59" y="63" font-size="5.5" fill="#64748b" text-anchor="middle">Staff</text>
                                    <text x="81" y="63" font-size="5.5" fill="#64748b" text-anchor="middle">Clerk</text>
                                    <text x="103" y="63" font-size="5.5" fill="#64748b" text-anchor="middle">CS</text>
                                    <text x="125" y="63" font-size="5.5" fill="#64748b" text-anchor="middle">Mgr</text>
                                    <text x="147" y="63" font-size="5.5" fill="#64748b" text-anchor="middle">Other</text>
                                </svg>
                            </div>
                        </section>

                        <!-- ACCOUNT CONTROLS & SECURITY -->
                        <section class="section-box">
                            <div class="section-header">
                                <span>ACCOUNT CONTROLS &amp; SECURITY</span>
                            </div>
                            <div class="section-body">
                                <div class="security-rows">
                                    <div class="security-line">
                                        <span>Key Account Security</span>
                                        <span class="security-num">351</span>
                                    </div>
                                    <div class="security-line">
                                        <span>Accouity Stats</span>
                                        <span class="security-num">80</span>
                                    </div>
                                    <div class="security-line">
                                        <span>Security Stats</span>
                                        <span class="security-num">0</span>
                                    </div>
                                    <div class="security-line">
                                        <span>Password Reset</span>
                                        <span aria-hidden="true">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="1.8">
                                                <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="security-line">
                                        <span>Sastcard Security</span>
                                        <span style="display:inline-flex;gap:5px;color:#475569;" aria-hidden="true">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <circle cx="9" cy="8" r="3"></circle>
                                                <path d="M2 20c0-3 3-5 7-5"></path>
                                            </svg>
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z"></path>
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <button type="submit" class="btn-save-roles">SAVE ACCOUNT CHANGES / ASSIGN ROLE</button>
                            </div>
                        </section>
                    </div>
                </div>
            </form>

            <!-- VIEW ALL ACCOUNTS PANEL -->
            <div id="allAccountsPanel" class="all-accounts-panel">
                <table class="accounts-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Department / Role</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($users ?? collect()) as $u)
                            <tr style="cursor:pointer;"
                                onclick="loadUserIntoForm('#GLA-USR-{{ $u->id }}', '{{ e($u->name ?? '') }}', '{{ e($u->email ?? '') }}', '{{ e($u->phone ?? '') }}', '{{ e($u->role ?? 'user') }}', '{{ e($u->status ?? 'Active') }}')"
                                title="Click to view user details in form">
                                <td>#GLA-USR-{{ $u->id }}</td>
                                <td>{{ $u->name ?? '-' }}</td>
                                <td>{{ ucfirst($u->role ?? 'user') }}</td>
                                <td>{{ $u->status ?? 'Active' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;">No user accounts found in database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function loadUserIntoForm(userIdCode, name, email, phone, role, status) {
            var idInput = document.getElementById('user_id_code');
            if (idInput) idInput.value = userIdCode || '';

            var custNameInput = document.getElementById('customer_name');
            if (custNameInput) custNameInput.value = name || '';

            var fullNameInput = document.getElementById('full_name');
            if (fullNameInput) fullNameInput.value = name || '';

            var emailInput = document.getElementById('customer_email');
            if (emailInput) emailInput.value = email || '';

            var phoneInput = document.getElementById('phone_number');
            if (phoneInput) phoneInput.value = phone || '';

            var roleSelect = document.getElementById('position_role_select');
            if (roleSelect && role) {
                roleSelect.value = role.toLowerCase();
            }

            var statusSelect = document.getElementById('customer_status');
            if (statusSelect && status) {
                statusSelect.value = status;
            }

            var accStatusSelect = document.getElementById('account_status_select');
            if (accStatusSelect && status) {
                accStatusSelect.value = status;
            }

            if (typeof switchUserTab === 'function') {
                switchUserTab('new');
            }
        }
    </script>

    <script>
        function switchUserTab(tab) {
            var newBtn = document.getElementById("tabNewUser");
            var listBtn = document.getElementById("tabAllAccounts");
            var formPanel = document.getElementById("userManagementFormPanel");
            var listPanel = document.getElementById("allAccountsPanel");

            if (tab === "list") {
                listBtn.classList.add("active");
                newBtn.classList.remove("active");
                formPanel.style.display = "none";
                listPanel.classList.add("active");
            } else {
                newBtn.classList.add("active");
                listBtn.classList.remove("active");
                formPanel.style.display = "block";
                listPanel.classList.remove("active");
            }
        }
    </script>
</body>
</html>