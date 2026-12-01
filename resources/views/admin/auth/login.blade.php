@php
    $loginLogo = \App\Models\Setting::getValue('business_logo', 'branding');
    $loginLogoUrl = $loginLogo ? asset('public/' . $loginLogo) : asset('public/assets/images/logo-whitelabelota.png');
@endphp
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/css/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@700;800&display=swap">
    <link href="{{ asset('public/assets/css/admin.css') }}?v={{ @filemtime(public_path('assets/css/admin.css')) }}" rel="stylesheet">
</head>
<body class="pg-admin-login">
    <div class="lg-shell">

        {{-- Left: brand panel --}}
        <aside class="lg-brand" aria-hidden="true">
            <div class="lg-brand-glow lg-brand-glow-1"></div>
            <div class="lg-brand-glow lg-brand-glow-2"></div>
            <div class="lg-brand-ring"></div>

            <div class="lg-brand-top">
                <span class="lg-brand-chip"><img src="{{ asset('public/assets/images/logo-whitelabelota.png') }}" alt="{{ config('app.name') }}" class="lg-brand-logo"></span>
            </div>

            <div class="lg-brand-body">
                <span class="lg-eyebrow"><i class="bi bi-building-lock"></i> Internal Workspace</span>
                <h2 class="lg-brand-title">Everything that runs {{ config('app.name') }}, in one place.</h2>
                <p class="lg-brand-text">Manage your website content and every enquiry your visitors send — from one private workspace.</p>

                <ul class="lg-points">
                    <li><span class="lg-point-ico"><i class="bi bi-chat-left-text"></i></span> Contact messages &amp; consultation requests</li>
                    <li><span class="lg-point-ico"><i class="bi bi-journal-text"></i></span> Blog posts &amp; categories</li>
                    <li><span class="lg-point-ico"><i class="bi bi-sliders"></i></span> Website &amp; email settings</li>
                    <li><span class="lg-point-ico"><i class="bi bi-person-gear"></i></span> Team users &amp; roles</li>
                </ul>
            </div>

            <div class="lg-brand-foot">&copy; {{ date('Y') }} {{ config('app.name') }} &middot; For internal team use only</div>
        </aside>

        {{-- Right: sign-in form --}}
        <main class="lg-panel">
            <div class="lg-form-wrap">
                <img src="{{ $loginLogoUrl }}" alt="{{ config('app.name') }}" class="lg-mobile-logo">

                <h1 class="lg-title">Welcome back</h1>
                <p class="lg-sub">Sign in with your team account to open the workspace.</p>

                @if(session('success'))
                    <div class="alert alert-success lg-alert">
                        <i class="bi bi-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger lg-alert">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>
                            @foreach($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </span>
                    </div>
                @endif

                <form class="login-form" id="loginForm" method="POST" action="{{ route('admin.signin.post') }}">
                    @csrf

                    <div class="lg-field">
                        <label for="email" class="lg-label">Email address</label>
                        <div class="lg-input">
                            <i class="bi bi-envelope lg-input-ico"></i>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="you@company.com"
                                   autocomplete="email"
                                   required
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="lg-field">
                        <label for="password" class="lg-label">Password</label>
                        <div class="lg-input">
                            <i class="bi bi-lock lg-input-ico"></i>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="Enter your password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="lg-eye" onclick="togglePassword()" aria-label="Show password">
                                <i class="bi bi-eye" id="password-toggle"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="login-btn" id="loginBtn">
                        <span class="btn-text">Sign in to dashboard <i class="bi bi-arrow-right"></i></span>
                        <span class="btn-spinner">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                            Signing in...
                        </span>
                    </button>
                </form>

                <p class="lg-secure"><i class="bi bi-shield-check"></i> Secure access for authorized personnel only</p>
            </div>
        </main>
    </div>

    <script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('password-toggle');
            const show = passwordInput.type === 'password';
            passwordInput.type = show ? 'text' : 'password';
            passwordToggle.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        }

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('is-loading');
            btn.disabled = true;
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.lg-alert').forEach(function (alert) {
                setTimeout(function () {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(function () { alert.remove(); }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>
