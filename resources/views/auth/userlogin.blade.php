<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLA | Member Login</title>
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
            max-width: 520px;
            background-color: #f6f7f9;
            border: 1.5px solid #091d42;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(9, 29, 66, 0.16);
        }

        .login-header {
            background-color: #071c42;
            padding: 20px 24px;
            text-align: center;
        }

        .login-title {
            color: #ffffff;
            font-size: 20px;
            font-weight: 500;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            line-height: 1.2;
        }

        .login-title span.divider {
            margin: 0 6px;
            opacity: 0.75;
            font-weight: 300;
        }

        .login-body {
            padding: 26px 34px 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-control {
            width: 100%;
            height: 42px;
            padding: 0 42px 0 14px;
            font-size: 14px;
            color: #111827;
            background-color: #f6f7f9;
            border: 1px solid #94a3b8;
            border-radius: 5px;
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .form-control::placeholder {
            color: #6b7280;
            font-size: 13.5px;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #071c42;
        }

        .input-icon-right {
            position: absolute;
            right: 12px;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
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
            color: #071c42;
        }

        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 14px 0 22px;
            gap: 12px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-group input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #071c42;
            cursor: pointer;
        }

        .checkbox-label {
            font-size: 14px;
            color: #1f2937;
            cursor: pointer;
            user-select: none;
        }

        .forgot-link {
            font-size: 13.5px;
            color: #1f2937;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .forgot-link:hover {
            color: #071c42;
        }

        .action-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .btn-login {
            flex: 0 0 215px;
            height: 42px;
            background-color: #eceef2;
            color: #071c42;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .btn-login:hover {
            background-color: #071c42;
            color: #ffffff;
            border-color: #071c42;
        }

        .signup-text {
            font-size: 13.5px;
            color: #1f2937;
            text-align: right;
        }

        .signup-link {
            color: #071c42;
            font-weight: 500;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .signup-link:hover {
            opacity: 0.8;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            font-size: 13px;
            padding: 8px 12px;
            border-radius: 5px;
            margin-bottom: 16px;
        }

        @media (max-width: 540px) {
            .login-body {
                padding: 22px 18px 24px;
            }

            .login-title {
                font-size: 16px;
                letter-spacing: 1.2px;
            }

            .action-row {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-login {
                flex: none;
                width: 100%;
            }

            .signup-text {
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h1 class="login-title">GLA <span class="divider">|</span> MEMBER LOGIN</h1>
        </div>

        <div class="login-body">
            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-wrapper">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            placeholder="[your.email@example.com]"
                            value="{{ old('email') }}"
                            required
                        >
                        <span class="input-icon-right" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="4"></circle>
                                <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path>
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrapper">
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
                            <svg id="lockIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember me & Forgot Password -->
                <div class="options-row">
                    <div class="checkbox-group">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                        >
                        <label for="remember" class="checkbox-label">Remember me</label>
                    </div>
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>

                <!-- Login Button & Sign Up Link -->
                <div class="action-row">
                    <button type="submit" class="btn-login">LOGIN</button>
                    <p class="signup-text">
                        Don't have an account? <a href="{{ route('register') }}" class="signup-link">Sign Up</a>
                    </p>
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