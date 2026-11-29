<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLA | Create Account</title>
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

        .register-card {
            position: relative;
            width: 100%;
            max-width: 780px;
            background-color: #f6f7f9;
            border: 1.5px solid #091d42;
            border-radius: 14px;
            padding: 34px 42px 36px;
            box-shadow: 0 18px 40px rgba(9, 29, 66, 0.16);
        }

        .close-btn {
            position: absolute;
            top: 16px;
            right: 20px;
            background: transparent;
            border: none;
            color: #4b5563;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            text-decoration: none;
            padding: 4px 6px;
            transition: color 0.2s ease;
        }

        .close-btn:hover {
            color: #071c42;
        }

        .register-title {
            text-align: center;
            color: #111827;
            font-size: 24px;
            font-weight: 500;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-bottom: 24px;
            font-family: Georgia, "Times New Roman", serif;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            column-gap: 24px;
            row-gap: 14px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-control,
        .form-select {
            width: 100%;
            height: 40px;
            padding: 0 38px 0 14px;
            font-size: 13.5px;
            color: #111827;
            background-color: #f6f7f9;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .form-control.no-icon {
            padding-right: 14px;
        }

        .form-select {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            color: #4b5563;
        }

        .form-select.has-value {
            color: #111827;
        }

        .form-control::placeholder {
            color: #6b7280;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff;
            border-color: #071c42;
        }

        .input-icon-right {
            position: absolute;
            right: 11px;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .toggle-icon-btn {
            position: absolute;
            right: 9px;
            background: transparent;
            border: none;
            color: #6b7280;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .toggle-icon-btn:hover {
            color: #071c42;
        }

        .terms-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 18px 0 22px;
        }

        .terms-row input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #071c42;
            cursor: pointer;
            flex-shrink: 0;
        }

        .terms-label {
            font-size: 13.5px;
            color: #1f2937;
            cursor: pointer;
            user-select: none;
        }

        .terms-label a {
            color: #111827;
            text-decoration: none;
        }

        .terms-label a:hover {
            text-decoration: underline;
        }

        .action-row {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .btn-signup {
            flex: 0 0 330px;
            height: 44px;
            background-color: #071c42;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-signup:hover {
            background-color: #103270;
        }

        .login-redirect {
            font-size: 13.5px;
            color: #1f2937;
        }

        .login-redirect a {
            color: #071c42;
            font-weight: 500;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .login-redirect a:hover {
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

        @media (max-width: 720px) {
            .register-card {
                padding: 28px 20px 26px;
            }

            .register-title {
                font-size: 19px;
                letter-spacing: 0.8px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .action-row {
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
            }

            .btn-signup {
                flex: none;
                width: 100%;
            }

            .login-redirect {
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <div class="register-card">
        <a href="{{ url('/') }}" class="close-btn" aria-label="Close">&times;</a>

        <h1 class="register-title">CREATE YOUR GLA ACCOUNT</h1>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="form-grid">
                <!-- Left Column -->
                <div>
                    <!-- First Name -->
                    <div class="input-wrapper" style="margin-bottom: 14px;">
                        <input
                            type="text"
                            name="first_name"
                            class="form-control no-icon"
                            placeholder="First Name"
                            value="{{ old('first_name') }}"
                            required
                        >
                    </div>

                    <!-- Last Name -->
                    <div class="input-wrapper" style="margin-bottom: 14px;">
                        <input
                            type="text"
                            name="last_name"
                            class="form-control no-icon"
                            placeholder="Last Name"
                            value="{{ old('last_name') }}"
                            required
                        >
                    </div>

                    <!-- Phone Number -->
                    <div class="input-wrapper" style="margin-bottom: 14px;">
                        <input
                            type="tel"
                            name="phone"
                            class="form-control"
                            placeholder="Phone Number"
                            value="{{ old('phone') }}"
                        >
                        <span class="input-icon-right" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </span>
                    </div>

                    <!-- Email Address -->
                    <div class="input-wrapper" style="margin-bottom: 14px;">
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Email Address"
                            value="{{ old('email') }}"
                            required
                        >
                        <span class="input-icon-right" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="M22 6l-10 7L2 6"></path>
                            </svg>
                        </span>
                    </div>

                    <!-- Create Password -->
                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Create Password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-icon-btn"
                            aria-label="Toggle Password"
                            onclick="toggleField('password')"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <!-- Confirm Password -->
                    <div class="input-wrapper" style="margin-bottom: 14px;">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Confirm Password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-icon-btn"
                            aria-label="Toggle Confirm Password"
                            onclick="toggleField('password_confirmation')"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Date of Birth (Optional) -->
                    <div class="input-wrapper" style="margin-bottom: 14px;">
                        <input
                            type="text"
                            id="dob"
                            name="dob"
                            class="form-control"
                            placeholder="Date of Birth (Optional)"
                            value="{{ old('dob') }}"
                            onfocus="this.type='date'"
                            onblur="if(!this.value)this.type='text'"
                        >
                        <span class="input-icon-right" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8 9l4-4 4 4"></path>
                                <path d="M16 15l-4 4-4-4"></path>
                            </svg>
                        </span>
                    </div>

                    <!-- Preferred Style -->
                    <div class="input-wrapper" style="margin-bottom: 14px;">
                        <select
                            name="preferred_style"
                            class="form-select"
                            onchange="this.classList.toggle('has-value', this.value !== '')"
                        >
                            <option value="">Preferred Style</option>
                            <option value="Casual">Casual</option>
                            <option value="Formal / Office">Formal / Office</option>
                            <option value="Streetwear">Streetwear</option>
                            <option value="Smart Casual">Smart Casual</option>
                        </select>
                        <span class="input-icon-right" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </span>
                    </div>

                    <!-- Size Preference -->
                    <div class="input-wrapper">
                        <select
                            name="size_preference"
                            class="form-select"
                            onchange="this.classList.toggle('has-value', this.value !== '')"
                        >
                            <option value="">Size Preference (e.g., Medium)</option>
                            <option value="S">Small (S)</option>
                            <option value="M">Medium (M)</option>
                            <option value="L">Large (L)</option>
                            <option value="XL">Extra Large (XL)</option>
                            <option value="XXL">XXL</option>
                        </select>
                        <span class="input-icon-right" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div class="terms-row">
                <input
                    type="checkbox"
                    id="terms"
                    name="terms"
                    value="1"
                    required
                >
                <label for="terms" class="terms-label">
                    I agree to the <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy Policy</a>.
                </label>
            </div>

            <!-- Sign Up Button & Login Redirect -->
            <div class="action-row">
                <button type="submit" class="btn-signup">SIGN UP</button>
                <p class="login-redirect">
                    Already have an account? <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </form>
    </div>

    <script>
        function toggleField(fieldId) {
            var input = document.getElementById(fieldId);
            if (!input) return;
            input.type = (input.type === "password") ? "text" : "password";
        }
    </script>
</body>
</html>