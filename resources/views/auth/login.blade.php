<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <title>{{ config('app.name') }} | Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin Panel Login">

    <link rel="shortcut icon" href="{{ asset('admin/images/favicon.ico') }}">

    <!-- CSS -->
    <link href="{{ asset('admin/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/custom.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #405189 0%, #0ab39c 100%);
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f3f9;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            overflow: hidden;
        }

        .auth-page-wrapper {
            width: 100%;
            min-height: 100vh;
            display: flex;
        }

        /* ── Left Brand Panel ────────────────────── */
        .auth-brand-panel {
            flex: 0 0 45%;
            background: var(--primary-gradient);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 3rem;
        }

        .auth-brand-panel::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
            top: -150px;
            right: -100px;
            animation: floatCircle 8s ease-in-out infinite;
        }

        .auth-brand-panel::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.03);
            bottom: -100px;
            left: -80px;
            animation: floatCircle 10s ease-in-out infinite reverse;
        }

        @keyframes floatCircle {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.05); }
        }

        .brand-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: #fff;
        }

        .brand-icon {
            width: 90px;
            height: 90px;
            border-radius: 24px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            backdrop-filter: blur(10px);
            animation: pulse-glow 3s ease-in-out infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(255,255,255,0.1); }
            50% { box-shadow: 0 0 40px rgba(255,255,255,0.2); }
        }

        .brand-icon i {
            font-size: 2.5rem;
            color: #fff;
        }

        .brand-content h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            letter-spacing: -0.5px;
        }

        .brand-content p {
            font-size: 1rem;
            opacity: 0.8;
            max-width: 320px;
            line-height: 1.6;
        }

        .brand-features {
            margin-top: 2.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            background: var(--glass-bg);
            border-radius: 12px;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(8px);
            transition: transform 0.3s ease, background 0.3s ease;
        }

        .brand-feature:hover {
            transform: translateX(8px);
            background: rgba(255,255,255,0.12);
        }

        .brand-feature i {
            font-size: 1.25rem;
            color: #0ab39c;
        }

        .brand-feature span {
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* ── Right Login Panel ───────────────────── */
        .auth-form-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: #f3f3f9;
            position: relative;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06), 0 1px 4px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .login-card .card-body {
            padding: 2.5rem;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #878a99;
            font-size: 0.9rem;
        }

        /* Form Styles */
        .form-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .auth-input {
            border: 1.5px solid #e9ebec;
            border-radius: 10px;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fff;
        }

        .auth-input:focus {
            border-color: #405189;
            box-shadow: 0 0 0 3px rgba(64, 81, 137, 0.12);
        }

        .auth-input.is-invalid {
            border-color: #f06548;
        }

        .auth-input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(240, 101, 72, 0.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .auth-input {
            padding-right: 3rem;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #878a99;
            cursor: pointer;
            padding: 4px;
            font-size: 1.1rem;
            transition: color 0.2s;
        }

        .password-toggle:hover {
            color: #405189;
        }

        .btn-login {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.8rem;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(64, 81, 137, 0.35);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login .spinner-border {
            display: none;
        }

        .btn-login.loading .spinner-border {
            display: inline-block;
        }

        .btn-login.loading .btn-text {
            display: none;
        }

        /* Remember me */
        .form-check-input:checked {
            background-color: #405189;
            border-color: #405189;
        }

        /* Error alert */
        .auth-alert {
            border-radius: 10px;
            border: none;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Footer */
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
        }

        .auth-footer p {
            color: #878a99;
            font-size: 0.85rem;
        }

        /* Floating Particles */
        .particles {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            animation: float-particle linear infinite;
        }

        @keyframes float-particle {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-10vh) rotate(720deg); opacity: 0; }
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .auth-brand-panel {
                display: none;
            }

            .auth-form-panel {
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            }
        }

        @media (max-width: 575.98px) {
            .login-card .card-body {
                padding: 1.75rem;
            }
        }
    </style>
</head>

<body>
    <div class="auth-page-wrapper">
        <!-- Left Brand Panel -->
        <div class="auth-brand-panel">
            <!-- Floating Particles -->
            <div class="particles" id="particles"></div>

            <div class="brand-content">
                <div class="brand-icon">
                    <i class="ri-shield-keyhole-line"></i>
                </div>

                <h2>{{ config('app.name', 'Inovant') }}</h2>
            </div>
        </div>

        <!-- Right Login Panel -->
        <div class="auth-form-panel">
            <div class="login-card">
                <div class="card">
                    <div class="card-body">
                        <div class="login-header">
                            <h4>Welcome Back!</h4>
                            <p>Sign in to continue to the Admin Panel</p>
                        </div>

                        <!-- Error Messages -->
                        @if($errors->any())
                            <div class="alert alert-danger auth-alert d-flex align-items-center" role="alert">
                                <i class="ri-error-warning-line me-2 fs-5"></i>
                                <div>{{ $errors->first() }}</div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
                            @csrf

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="position-relative">
                                    <input type="email"
                                           class="form-control auth-input @error('email') is-invalid @enderror"
                                           id="email"
                                           name="email"
                                           placeholder="Enter your email"
                                           value="{{ old('email') }}"
                                           required
                                           autofocus>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="password-wrapper">
                                    <input type="password"
                                           class="form-control auth-input @error('password') is-invalid @enderror"
                                           id="password"
                                           name="password"
                                           placeholder="Enter your password"
                                           required>
                                    <button type="button" class="password-toggle" id="togglePassword">
                                        <i class="ri-eye-off-line" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember"
                                        {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember" style="font-size: 0.875rem; color: #878a99;">
                                        Remember me
                                    </label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary btn-login w-100" id="btnLogin">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                <span class="btn-text">
                                    <i class="ri-login-box-line me-1"></i> Sign In
                                </span>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="auth-footer">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Inovant') }}. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('ri-eye-off-line');
                icon.classList.add('ri-eye-line');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('ri-eye-line');
                icon.classList.add('ri-eye-off-line');
            }
        });

        // Login button loading state
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('btnLogin');
            btn.classList.add('loading');
            btn.disabled = true;
        });

        // Generate floating particles
        (function createParticles() {
            const container = document.getElementById('particles');
            if (!container) return;

            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.width = particle.style.height = (Math.random() * 6 + 3) + 'px';
                particle.style.animationDuration = (Math.random() * 10 + 8) + 's';
                particle.style.animationDelay = (Math.random() * 8) + 's';
                container.appendChild(particle);
            }
        })();
    </script>
</body>

</html>
