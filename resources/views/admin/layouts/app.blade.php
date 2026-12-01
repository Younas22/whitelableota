<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/css/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/css/toastify.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@700;800&display=swap">
    <link href="{{ asset('public/assets/css/admin.css') }}?v={{ @filemtime(public_path('assets/css/admin.css')) }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="design-nova theme-sidebar-fixed theme-navbar-fixed theme-shadow theme-animated @yield('page_class')">
    <script>
        if (localStorage.getItem('novaSidebarCollapsed') === '1') {
            document.body.classList.add('nova-sidebar-collapsed');
        }
    </script>
    <button type="button" class="sidebar-reopen-btn" onclick="toggleNovaSidebar()" aria-label="Open sidebar">
        <i class="bi bi-layout-sidebar-inset"></i>
    </button>

    @include('admin.layouts.sidebar')

    <div class="main-content">
        @include('admin.layouts.header')

        <div class="content-area p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif


            @yield('content')
        </div>

        @include('admin.layouts.footer')
    </div>

    @include('admin.layouts.partials.scripts')
    <script>
        function toggleNovaSidebar() {
            var collapsed = document.body.classList.toggle('nova-sidebar-collapsed');
            localStorage.setItem('novaSidebarCollapsed', collapsed ? '1' : '0');
        }
    </script>
    @stack('scripts')
    @include('admin.partials.logo-picker')
</body>
</html>
