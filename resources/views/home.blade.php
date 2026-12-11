<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Theme State Initializer (Fast, prevent theme flash) -->
    <script>
        try {
            var savedTheme = localStorage.getItem('sh-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        } catch (e) {}
    </script>
    <title>{{ ($initialMode ?? 'login') === 'register' ? 'Register Buyer Account — BRX AGRO GLOBAL' : 'Sign In — BRX AGRO GLOBAL' }}</title>
    <meta name="description" content="Sign in or register an institutional commodity buyer account with BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA to place sample orders, request FOB/CIF quotes, and track export shipments.">
    <meta name="robots" content="index, follow">
    @if(!empty(config('services.google.site_verification')))
        <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
    @endif
    @include('partials.google-analytics')
    <link rel="canonical" href="{{ ($initialMode ?? 'login') === 'register' ? route('register') : route('login') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA">
    <meta property="og:title" content="{{ ($initialMode ?? 'login') === 'register' ? 'Register Buyer Account — BRX AGRO GLOBAL' : 'Sign In — BRX AGRO GLOBAL' }}">
    <meta property="og:description" content="Institutional buyer portal for BRX AGRO GLOBAL Brazilian commodity origination and export.">
    <meta property="og:url" content="{{ ($initialMode ?? 'login') === 'register' ? route('register') : route('login') }}">
    <meta property="og:image" content="{{ asset('img/BRX Agro Global Product Emblem.png') }}">
    <!-- Badge Favicon (With 192x192 & 512x512 Rounded Maskable Icons) -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('img/icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('img/icon-512x512.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BRX Agro">
    <style>
        @media all and (display-mode: standalone), (display-mode: window-controls-overlay), (display-mode: fullscreen) {
            html {
                background-color: #0b0f14 !important;
                height: 100% !important;
                overflow: hidden !important;
            }
            body {
                border-radius: 16px !important; /* Standard 16px OS window curvature */
                overflow-x: hidden !important;
                overflow-y: auto !important;
                min-height: 100vh !important;
                margin: 0 !important;
                box-shadow: 0 0 0 1px rgba(120, 162, 47, 0.22), 0 12px 48px rgba(0, 0, 0, 0.6) !important;
            }
        }
    </style>

    <!-- Local Self-Hosted Assets -->
    <link rel="stylesheet" href="{{ asset('lib/boxicons/boxicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/comic-relief.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/open-sans.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=4.9">
</head>

<body>

    <!-- Notification Toast -->
    <div id="toast" class="toast" role="alert" aria-live="assertive">
        <i id="toastIcon" class='bx bx-info-circle'></i>
        <span id="toastMsg"></span>
    </div>

    <div class="wrapper">
        <div class="top-nav-bar">
            <a href="{{ route('home') }}" class="back-home-link">
                <i class='bx bx-left-arrow-alt'></i> Back to Homepage
            </a>
            <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Toggle dark/light theme" title="Toggle theme">
                <i class='bx bxs-sun theme-icon-sun'></i>
                <i class='bx bxs-moon theme-icon-moon'></i>
            </button>
        </div>

        <div class="container {{ ($initialMode ?? 'login') === 'register' ? 'active' : '' }}" id="container">
            <!-- Curved Animated Background Shapes -->
            <div class="curved-shape"></div>
            <div class="curved-shape2"></div>

            <!-- ================= LOGIN FORM ================= -->
            <div class="form-box Login">
                <h2 class="animation" style="--li: 0s; --lo: 0.5s;">Login</h2>
                <form id="loginForm" action="{{ route('login.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="input-box animation" style="--li: 0.1s; --lo: 0.4s;">
                        <input type="text" id="loginUsername" name="username" placeholder=" " value="{{ old('username', session('registered_username', '')) }}" required spellcheck="false" autocomplete="username">
                        <label for="loginUsername">Username</label>
                        <i class='bx bxs-user'></i>
                    </div>

                    <div class="input-box animation" style="--li: 0.2s; --lo: 0.3s;">
                        <input type="password" id="loginPassword" name="password" placeholder=" " required autocomplete="current-password">
                        <label for="loginPassword">Password</label>
                        <i class='bx bx-hide toggle-pass' id="toggleLoginPass" title="Toggle password visibility"
                            role="button" tabindex="0"></i>
                    </div>

                    <div class="forgot-pass-row animation" style="--li: 0.25s; --lo: 0.25s;">
                        <a href="{{ route('password.request') }}" class="forgot-pass-link">Forgot password?</a>
                    </div>

                    <!-- Lockout Alert -->
                    <div id="lockoutNotice" class="lockout-notice" style="display: none;">
                        <i class='bx bxs-error-circle'></i>
                        <span id="lockoutTimer"></span>
                    </div>

                    <div class="btn-box animation" style="--li: 0.3s; --lo: 0.2s;">
                        <button type="submit" id="btnLogin" class="btn">Login</button>
                    </div>

                    <div class="oauth-box animation" style="--li: 0.35s; --lo: 0.15s;">
                        <div class="oauth-divider">
                            <span>or</span>
                        </div>
                        <a href="{{ route('auth.google') }}" class="btn-google" id="btnGoogleLogin">
                            <svg class="google-svg" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                                <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                            </svg>
                            <span>Continue with Google</span>
                        </a>
                    </div>

                    <div class="logreg-link animation" style="--li: 0.4s; --lo: 0.1s;">
                        <p>Don't have an account? <a href="javascript:void(0)" class="SignUpLink">Sign&nbsp;Up</a></p>
                    </div>
                </form>
            </div>

            <!-- ================= LOGIN INFO TEXT (RIGHT SIDE) ================= -->
            <div class="info-text Login">
                <div class="produce-preview-card animation" style="--li: 0s; --lo: 0.35s;">
                    <img src="{{ asset('img/sunflower-bg.webp') }}" alt="Sunflower Plants and Sunflower Oil" class="produce-card-img" onerror="this.onerror=null;this.src='{{ asset('img/sunflower-bg.jpg') }}'">
                    <div class="produce-card-badge gold">
                        <i class='bx bxs-sun'></i> Sunflowers &amp; Pure Oil
                    </div>
                </div>
                <h2 class="animation" style="--li: 0.1s; --lo: 0.25s;">WELCOME BACK!</h2>
                <p class="animation" style="--li: 0.2s; --lo: 0.15s;">
                    Sign in to continue to your account.
                </p>
            </div>

            <!-- ================= REGISTER FORM ================= -->
            <div class="form-box Register">
                <h2 class="animation" style="--li: 0s; --lo: 0.6s;">Register</h2>
                <div class="register-peppers-strip animation" style="--li: 0.04s; --lo: 0.55s;">
                    <img src="{{ asset('img/banner-container-cargo.webp') }}" alt="Direct Deepwater Container Cargo &amp; Ocean Freight" class="peppers-strip-thumb" onerror="this.onerror=null;this.src='{{ asset('img/banner-container-cargo.jpg') }}'">
                    <div class="peppers-strip-text">
                        <span class="peppers-pill-group">
                            <span class="pill green">FOB</span>
                            <span class="pill yellow">CIF</span>
                            <span class="pill red">CFR</span>
                        </span>
                        <span class="peppers-subtitle">Container Cargo &amp; Ocean Freight</span>
                    </div>
                </div>
                <form id="registerForm" action="{{ route('register') }}" method="POST" novalidate>
                    @csrf
                    <div class="input-box animation" style="--li: 0.08s; --lo: 0.5s;">
                        <input type="text" id="regUsername" name="username" placeholder=" " required spellcheck="false" autocomplete="username">
                        <label for="regUsername">Username</label>
                        <i class='bx bxs-user'></i>
                    </div>

                    <div class="input-box animation" style="--li: 0.16s; --lo: 0.4s;">
                        <input type="email" id="regEmail" name="email" placeholder=" " required spellcheck="false" autocomplete="email">
                        <label for="regEmail">Email</label>
                        <i class='bx bxs-envelope'></i>
                    </div>

                    <div class="input-box password-box animation" style="--li: 0.24s; --lo: 0.3s;">
                        <input type="password" id="regPassword" name="password" placeholder=" " required autocomplete="new-password">
                        <label for="regPassword">Password</label>
                        <i class='bx bx-hide toggle-pass' id="toggleRegPass" title="Toggle password visibility"
                            role="button" tabindex="0"></i>
                    </div>

                    <!-- Password Strength Meter -->
                    <div id="strengthContainer" class="strength-container animation" style="--li: 0.32s; --lo: 0.25s;">
                        <div class="strength-bar-track">
                            <div id="strengthBar" class="strength-bar"></div>
                        </div>
                        <div class="strength-meta">
                            <span id="strengthLabel" class="strength-label"></span>
                            <span id="strengthHint" class="strength-hint"></span>
                        </div>
                    </div>

                    <div class="btn-box animation" style="--li: 0.38s; --lo: 0.2s;">
                        <button type="submit" id="btnRegister" class="btn">Register</button>
                    </div>

                    <div class="oauth-box animation" style="--li: 0.42s; --lo: 0.15s;">
                        <div class="oauth-divider">
                            <span>or</span>
                        </div>
                        <a href="{{ route('auth.google') }}" class="btn-google" id="btnGoogleRegister">
                            <svg class="google-svg" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                                <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                            </svg>
                            <span>Sign&nbsp;up with Google</span>
                        </a>
                    </div>

                    <div class="logreg-link animation" style="--li: 0.48s; --lo: 0.1s;">
                        <p>Already have an account? <a href="javascript:void(0)" class="SignInLink">Sign&nbsp;In</a></p>
                    </div>
                </form>
            </div>

            <!-- ================= REGISTER INFO TEXT (LEFT SIDE) ================= -->
            <div class="info-text Register">
                <div class="produce-preview-card animation" style="--li: 0s; --lo: 0.35s;">
                    <img src="{{ asset('img/banner-container-cargo.webp') }}" alt="Direct Deepwater Container Cargo &amp; Ocean Freight" class="produce-card-img" onerror="this.onerror=null;this.src='{{ asset('img/banner-container-cargo.jpg') }}'">
                    <div class="produce-card-badge peppers">
                        <i class='bx bxs-ship'></i>
                        <span>Container Cargo</span>
                    </div>
                </div>
                <h2 class="animation" style="--li: 0.1s; --lo: 0.25s;">CONTAINER LOGISTICS</h2>
                <p class="animation" style="--li: 0.2s; --lo: 0.15s;">
                    Create an institutional buyer account to request FOB/CIF container quotes and deepwater vessel allocation.
                </p>
            </div>

            <!-- ================= AUTHENTICATED ACTIVE SESSION VIEW ================= -->
            <div id="authSuccessOverlay" class="auth-overlay" style="display: {{ isset($authenticatedUser) && $authenticatedUser ? 'flex' : 'none' }};">
                <div class="auth-card">
                    <i class='bx bxs-check-shield auth-shield-icon'></i>
                    <h2>Signed In</h2>
                    <p class="auth-user-msg">Welcome back, <strong id="authUsername">{{ $authenticatedUser?->name ?? 'User' }}</strong>!</p>
                    <div class="auth-meta-badge">
                        <span class="auth-dot"></span> Active Session
                    </div>
                    <a id="btnGoHome" href="{{ isset($authenticatedUser) && $authenticatedUser?->isAdmin() ? route('admin.dashboard') : route('home') }}" class="btn btn-go-home">
                        Continue to Homepage
                    </a>
                    <button id="btnLogout" data-logout-url="{{ route('logout') }}" class="btn btn-logout">Sign Out</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/auth.js') }}?v=4.8"></script>
    @if(session('toast_success') || session('toast_error') || session('toast_info'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                @if(session('toast_success'))
                    showToast(@json(session('toast_success')), 'success');
                @elseif(session('toast_error'))
                    showToast(@json(session('toast_error')), 'error');
                @else
                    showToast(@json(session('toast_info')), 'info');
                @endif
            });
        </script>
    @endif
</body>

</html>
