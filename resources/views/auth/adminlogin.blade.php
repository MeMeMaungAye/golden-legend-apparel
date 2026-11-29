<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLA | Admin Portal Login</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #eceef2;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 490px;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 14px 35px rgba(10, 25, 55, 0.16);
        }

        .login-header {
            background-color: #0b2452;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: #ffffff;
        }

        .brand-badge {
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            flex-shrink: 0;
        }

        .login-title {
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            line-height: 1.2;
        }

        .login-title span.divider {
            margin: 0 6px;
            opacity: 0.7;
            font-weight: 300;
        }

        .login-body {
            padding: 24px 32px 26px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 500;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 11px;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 38px;
            padding: 0 38px 0 36px;
            font-size: 13.5px;
            color: #111827;
            background-color: #f3f4f6;
            border: 1px solid #9ca3af;
            border-radius: 4px;
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .form-control::placeholder {
            color: #4b5563;
            font-size: 13px;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #0b2452;
        }

        .toggle-password-btn {
            position: absolute;
            right: 10px;
            background: transparent;
            border: none;
            color: #6b7280;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .toggle-password-btn:hover {
            color: #0b2452;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 14px 0 18px;
        }

        .checkbox-group input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #0b2452;
            cursor: pointer;
        }

        .checkbox-label {
            font-size: 13.5px;
            color: #1f2937;
            cursor: pointer;
            user-select: none;
        }

        .btn-submit {
            width: 100%;
            height: 40px;
            background-color: #0b2452;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-submit:hover {
            background-color: #133575;
        }

        .login-footer {
            margin-top: 16px;
            text-align: center;
        }

        .security-note {
            font-size: 12.5px;
            color: #4b5563;
            margin-bottom: 10px;
        }

        .forgot-link {
            display: inline-block;
            font-size: 13px;
            color: #111827;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .forgot-link:hover {
            color: #0b2452;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            font-size: 12.5px;
            padding: 8px 12px;
            border-radius: 4px;
            margin-bottom: 14px;
        }

        @media (max-width: 520px) {
            .login-body {
                padding: 20px 18px 22px;
            }

            .login-title {
                font-size: 13.5px;
                letter-spacing: 1px;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <span class="brand-badge" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 2L4 5.5v6.2c0 5.2 3.4 9.9 8 11.3 4.6-1.4 8-6.1 8-11.3V5.5L12 2z"></path>
                    <path d="M12 6l4 2v4c0 2.8-1.7 5.3-4 6.2-2.3-.9-4-3.4-4-6.2V8l4-2z"></path>
                </svg>
            </span>
            <h1 class="login-title">GLA <span class="divider">|</span> ADMIN PORTAL LOGIN</h1>
        </div>

        <div class="login-body">
            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                <!-- Admin ID / Work Email -->
                <div class="form-group">
                    <label for="email" class="form-label">Admin ID / Work Email</label>
                    <div class="input-wrapper">
                        <span class="input-icon-left" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="M22 6l-10 7L2 6"></path>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="email"
                            name="email"
                            class="form-control"
                            placeholder="[admin@gla-apparel.com]"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon-left" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="[your.password.here]"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password-btn"
                            id="togglePasswordBtn"
                            aria-label="Toggle Password Visibility"
                            onclick="togglePasswordVisibility()"
                        >
                            <svg id="eyeOffIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- 2FA Security Code / PIN -->
                <div class="form-group">
                    <label for="otp_code" class="form-label">2FA Security Code / PIN</label>
                    <div class="input-wrapper">
                        <span class="input-icon-left" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="7.5" cy="15.5" r="5.5"></circle>
                                <path d="M21 2l-9.6 9.6"></path>
                                <path d="M15.5 7.5l3 3L22 7l-3-3"></path>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="otp_code"
                            name="otp_code"
                            class="form-control"
                            placeholder="[6-digit OTP]"
                            maxlength="6"
                        >
                    </div>
                </div>

                <!-- Trusted Device -->
                <div class="checkbox-group">
                    <input
                        type="checkbox"
                        id="trusted_device"
                        name="trusted_device"
                        value="1"
                    >
                    <label for="trusted_device" class="checkbox-label">Trusted Device (This session only)</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">SECURE ADMIN LOGIN</button>

                <div class="login-footer">
                    <p class="security-note">Authorized Personnel Only • Monitored Session</p>
                    <a href="#" class="forgot-link">Forgot Credentials?</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            var input = document.getElementById("password");
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>
</body>
</html>