<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLA Apparel | User Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --navy-dark: #071e4b;
            --navy-mid: #0c2b66;
            --blue-bar: #3567a6;
            --blue-bar-top: #4b7bb5;
            --blue-bar-bot: #275287;
            --sidebar-bg: #2f5f99;
            --sidebar-pill: #4d7db5;
            --page-bg: #eef2f7;
            --border-navy: #1d3f73;
            --text-light: #ffffff;
            --text-muted: #cbd5e1;
        }

        body {
            min-height: 100vh;
            background-color: var(--page-bg);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: var(--text-light);
            padding: 16px;
        }

        .dashboard-frame {
            max-width: 1380px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 2px solid var(--border-navy);
            padding: 14px 16px 20px;
        }

        /* Top Bar */
        .topbar {
            background: linear-gradient(180deg, var(--blue-bar-top) 0%, var(--blue-bar) 50%, var(--blue-bar-bot) 100%);
            border-radius: 10px;
            padding: 10px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 3px 8px rgba(7, 30, 75, 0.22);
            margin-bottom: 14px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 22px;
            flex: 1;
        }

        .brand-logo {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: var(--text-light);
            text-decoration: none;
            white-space: nowrap;
        }

        .menu-toggle-btn {
            background: transparent;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            border-radius: 4px;
        }

        .menu-toggle-btn:hover {
            background-color: rgba(255, 255, 255, 0.14);
        }

        .search-box {
            position: relative;
            width: 100%;
            max-width: 360px;
        }

        .search-input {
            width: 100%;
            height: 28px;
            padding: 0 12px 0 30px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            background: linear-gradient(180deg, #4b7bb3 0%, #5c8bc2 100%);
            color: var(--text-light);
            font-size: 12.5px;
            outline: none;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.88);
            text-align: center;
        }

        .search-input:focus {
            background: #ffffff;
            color: #0f172a;
        }

        .search-icon {
            position: absolute;
            left: 9px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.9);
            pointer-events: none;
            display: inline-flex;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .member-badge-text {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.92);
            white-space: nowrap;
        }

        .profile-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(180deg, #6492c7 0%, #4672a8 100%);
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            flex-shrink: 0;
        }

        /* Workspace */
        .workspace {
            display: flex;
            gap: 18px;
            align-items: stretch;
        }

        /* Sidebar */
        .sidebar {
            width: 228px;
            flex-shrink: 0;
            background-color: var(--sidebar-bg);
            padding: 14px 12px;
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            display: none;
        }

        .sidebar-pill-container {
            background-color: var(--sidebar-pill);
            border-radius: 56px;
            padding: 22px 14px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            flex: 1;
            justify-content: center;
        }

        .nav-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: 46px;
            padding: 8px 10px;
            background: linear-gradient(180deg, #0b2963 0%, #06183d 100%);
            color: var(--text-light);
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 500;
            line-height: 1.3;
            border: 1px solid #3c699e;
            box-shadow: 0 3px 6px rgba(4, 16, 42, 0.35);
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .nav-btn:hover {
            filter: brightness(1.15);
            transform: translateY(-1px);
        }

        .nav-btn.active {
            border-color: #93c5fd;
            box-shadow: 0 0 0 1px rgba(147, 197, 253, 0.45), 0 4px 8px rgba(4, 16, 42, 0.45);
        }

        /* 5-Panel Bevel Grid */
        .widgets-grid {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 150px 1fr;
            grid-template-rows: 1fr 1fr;
            gap: 18px 20px;
            align-items: stretch;
            padding-top: 4px;
        }

        .bevel-panel {
            background: linear-gradient(145deg, #0b2a66 0%, #071e4b 55%, #051638 100%);
            border-top: 3px solid #2b5496;
            border-left: 3px solid #234782;
            border-right: 3px solid #030e24;
            border-bottom: 3px solid #020a1a;
            box-shadow: 0 6px 14px rgba(5, 22, 56, 0.25);
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 225px;
        }

        .panel-top-left {
            grid-column: 1;
            grid-row: 1;
        }

        .panel-bottom-left {
            grid-column: 1;
            grid-row: 2;
        }

        .panel-center-pill {
            grid-column: 2;
            grid-row: 1 / 3;
            align-self: center;
            min-height: 295px;
            border-radius: 34px;
            background: linear-gradient(180deg, #0c2c6b 0%, #071e4b 60%, #041330 100%);
            border: 2px solid #254b87;
            box-shadow: 0 8px 18px rgba(5, 22, 56, 0.32);
            padding: 20px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
        }

        .panel-top-right {
            grid-column: 3;
            grid-row: 1;
        }

        .panel-bottom-right {
            grid-column: 3;
            grid-row: 2;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            padding-bottom: 8px;
        }

        .panel-title {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.3px;
            color: var(--text-light);
        }

        .panel-link {
            font-size: 11.5px;
            color: #93c5fd;
            text-decoration: none;
        }

        .panel-link:hover {
            text-decoration: underline;
        }

        .kpi-big {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 4px;
        }

        .kpi-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 12px;
        }

        .stat-chips {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .stat-chip {
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 6px;
            padding: 8px 10px;
        }

        .stat-chip-num {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
        }

        .stat-chip-lbl {
            font-size: 11px;
            color: var(--text-muted);
        }

        .info-lines {
            display: flex;
            flex-direction: column;
            gap: 7px;
            font-size: 12px;
            color: #e2e8f0;
        }

        .info-line {
            background-color: rgba(255, 255, 255, 0.06);
            padding: 7px 10px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .status-tag {
            font-size: 10.5px;
            padding: 2px 7px;
            border-radius: 999px;
            background-color: rgba(96, 165, 250, 0.25);
            color: #bfdbfe;
            white-space: nowrap;
        }

        .center-pill-title {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #93c5fd;
        }

        .center-pref-box {
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 10px;
            padding: 8px 6px;
            width: 100%;
        }

        .center-pref-num {
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
        }

        .center-pref-txt {
            font-size: 10.5px;
            color: var(--text-muted);
        }

        .center-action-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            width: 100%;
        }

        .center-mini-btn {
            display: block;
            width: 100%;
            padding: 7px 6px;
            font-size: 11px;
            font-weight: 600;
            color: #ffffff;
            background-color: rgba(59, 130, 246, 0.28);
            border: 1px solid rgba(147, 197, 253, 0.4);
            border-radius: 8px;
            text-decoration: none;
        }

        .center-mini-btn:hover {
            background-color: rgba(59, 130, 246, 0.48);
        }

        @media (max-width: 1024px) {
            .widgets-grid {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: auto;
            }

            .panel-center-pill {
                grid-column: 1 / -1;
                grid-row: auto;
                flex-direction: row;
                min-height: auto;
                border-radius: 18px;
                padding: 14px 16px;
                gap: 14px;
            }

            .center-action-list {
                flex-direction: row;
                width: auto;
            }

            .panel-top-left,
            .panel-top-right,
            .panel-bottom-left,
            .panel-bottom-right {
                grid-column: auto;
                grid-row: auto;
            }
        }

        @media (max-width: 768px) {
            .workspace {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .sidebar-pill-container {
                border-radius: 18px;
            }

            .widgets-grid {
                grid-template-columns: 1fr;
            }

            .panel-center-pill {
                flex-direction: column;
            }

            .center-action-list {
                flex-direction: column;
                width: 100%;
            }

            .member-badge-text {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-frame">
        <!-- Top Header Bar -->
        <header class="topbar">
            <div class="topbar-left">
                <a href="{{ route('user.dashboard') }}" class="brand-logo">GLA Apparel</a>

                <button type="button" class="menu-toggle-btn" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>

                <div class="search-box">
                    <span class="search-icon" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input type="text" id="userDashboardSearch" class="search-input" placeholder="Search">
                </div>
            </div>

            <div class="topbar-right" style="display: flex; align-items: center; gap: 10px;">
                <a href="{{ route('home') }}" class="center-mini-btn" style="padding: 5px 12px; font-size: 12px; text-decoration: none;">Home</a>
                {{-- @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="center-mini-btn" style="padding: 5px 12px; font-size: 12px; text-decoration: none;">Admin Dashboard</a>
                @endif --}}
                <span class="member-badge-text">Member Account</span>
                <div class="profile-circle" title="User Profile">{{ strtoupper(substr(auth()->user()->name ?? 'MM', 0, 2)) }}</div>
            </div>
        </header>

        <!-- Sidebar + 5-Panel Content -->
        <div class="workspace">
            <aside id="userSidebar" class="sidebar">
                <div class="sidebar-pill-container">
                    <a href="{{ route('user.dashboard') }}" class="nav-btn active">User Dashboard</a>
                    <a href="{{ url('/user/profile') }}" class="nav-btn">User Profile &amp; Account Settings</a>
                    <a href="{{ url('/user/address') }}" class="nav-btn">Shipping &amp; Delivery Address Form</a>
                    <a href="{{ url('/user/checkout') }}" class="nav-btn">Checkout &amp; Payment Slip Upload Form</a>
                </div>
            </aside>

            <main class="widgets-grid">
                <!-- 1. Top-Left: My Orders Overview -->
                <section class="bevel-panel panel-top-left">
                    <div>
                        <div class="panel-header">
                            <h2 class="panel-title">My Orders</h2>
                            <a href="{{ url('/user/checkout') }}" class="panel-link">Orders</a>
                        </div>
                        <div class="kpi-big">{{ number_format($userOrdersCount ?? 0) }} Orders</div>
                        <div class="kpi-sub">Your apparel order &amp; delivery summary</div>
                    </div>

                    <div class="stat-chips">
                        <div class="stat-chip">
                            <div class="stat-chip-num">{{ $inDeliveryCount ?? 0 }}</div>
                            <div class="stat-chip-lbl">In Delivery</div>
                        </div>
                        <div class="stat-chip">
                            <div class="stat-chip-num">{{ $deliveredOrdersCount ?? 0 }}</div>
                            <div class="stat-chip-lbl">Delivered</div>
                        </div>
                        <div class="stat-chip">
                            <div class="stat-chip-num">{{ $slipReviewCount ?? 0 }}</div>
                            <div class="stat-chip-lbl">Slip Review</div>
                        </div>
                        <div class="stat-chip">
                            <div class="stat-chip-num">{{ number_format($totalSpent ?? 0) }}</div>
                            <div class="stat-chip-lbl">Total Spent (MMK)</div>
                        </div>
                    </div>
                </section>

                <!-- 2. Center Pill: Quick Member Actions -->
                <section class="panel-center-pill">
                    <div class="center-pill-title">Member Hub</div>

                    <div class="center-pref-box">
                        <div class="center-pref-num">{{ auth()->user()->size_preference ?? 'Size L' }}</div>
                        <div class="center-pref-txt">{{ auth()->user()->preferred_style ?? 'Smart Casual Style' }}</div>
                    </div>

                    <div class="center-action-list">
                        <a href="{{ url('/order-now') }}" class="center-mini-btn">Order Now</a>
                        <a href="{{ url('/user/checkout') }}" class="center-mini-btn">Upload Slip</a>
                        <a href="{{ url('/user/address') }}" class="center-mini-btn">My Address</a>
                    </div>
                </section>

                <!-- 3. Top-Right: Shipping & Delivery Address -->
                <section class="bevel-panel panel-top-right">
                    <div>
                        <div class="panel-header">
                            <h2 class="panel-title">Delivery Address</h2>
                            <a href="{{ url('/user/address') }}" class="panel-link">Edit</a>
                        </div>
                        <div class="kpi-big">{{ $defaultAddress->city ?? 'Not Set' }}</div>
                        <div class="kpi-sub">Default shipping destination</div>
                    </div>

                    <div class="info-lines">
                        <div class="info-line">
                            <span>Recipient</span>
                            <strong>{{ $defaultAddress->recipient_name ?? (auth()->user()->name ?? '-') }}</strong>
                        </div>
                        <div class="info-line">
                            <span>Address</span>
                            <span>{{ $defaultAddress->street_address ?? 'No address saved yet' }}</span>
                        </div>
                    </div>
                </section>

                <!-- 4. Bottom-Left: Recent Order History -->
                <section class="bevel-panel panel-bottom-left">
                    <div>
                        <div class="panel-header">
                            <h2 class="panel-title">Recent Orders</h2>
                            <a href="{{ url('/user/checkout') }}" class="panel-link">View All</a>
                        </div>
                    </div>

                    <div class="info-lines">
                        @forelse(($recentUserOrders ?? collect()) as $order)
                            <div class="info-line">
                                <span>{{ $order->order_number ?? ('#GLA-ORD-' . $order->id) }}</span>
                                <span class="status-tag">{{ $order->status ?? 'Pending' }}</span>
                            </div>
                        @empty
                            <div class="info-line">
                                <span>No orders yet</span>
                                <span class="status-tag">Empty</span>
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- 5. Bottom-Right: Profile & Account Settings -->
                <section class="bevel-panel panel-bottom-right">
                    <div>
                        <div class="panel-header">
                            <h2 class="panel-title">Account &amp; Profile</h2>
                            <a href="{{ url('/user/profile') }}" class="panel-link">Settings</a>
                        </div>
                        <div class="kpi-big">{{ auth()->user()->name ?? 'Active Member' }}</div>
                        <div class="kpi-sub">Personal details &amp; style preferences</div>
                    </div>

                    <div class="info-lines">
                        <div class="info-line">
                            <span>Email</span>
                            <span>{{ auth()->user()->email ?? '-' }}</span>
                        </div>
                        <div class="info-line">
                            <span>Phone</span>
                            <span>{{ auth()->user()->phone ?? '-' }}</span>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            var sidebar = document.getElementById("userSidebar");
            if (sidebar) {
                sidebar.classList.toggle("collapsed");
            }
        }
    </script>
</body>
</html>