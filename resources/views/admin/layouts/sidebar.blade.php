@php
    $siteLogo = \App\Models\Setting::getValue('business_logo', 'branding');
    $siteLogoUrl = $siteLogo ? asset('public/' . $siteLogo) : asset('public/assets/images/tbp.png');
    $sbAllowed = auth()->user()->allowedModules();
    $can = fn (string ...$keys) => (bool) array_intersect($keys, $sbAllowed);
    $usersOpen = request()->routeIs('admin.users*', 'admin.roles*');
@endphp
<div class="sidebar">

    <div class="sidebar-header">
        <button class="sidebar-toggle d-lg-none" type="button" onclick="toggleSidebar()" aria-label="Close menu">
            <i class="bi bi-x-lg"></i>
        </button>
        <a href="{{ auth()->user()->homeUrl() ?? url('/') }}" class="sidebar-brand">
            <img src="{{ \App\Services\BrandLogo::src('admin_sidebar') }}" alt="{{ config('app.name') }}" class="sidebar-logo"{!! \App\Services\BrandLogo::attrs('admin_sidebar') !!}>
            <span class="sidebar-brand-sub">Internal Management System</span>
        </a>
        <button class="sidebar-collapse-btn" type="button" onclick="toggleNovaSidebar()" aria-label="Collapse sidebar">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>
    </div>

    <nav class="sidebar-nav">

        @if($can('dashboard'))
        <span class="sb-section-label">Overview</span>
        @endif
        @if($can('dashboard'))
        <a href="{{ route('admin.dashboard.index') }}" class="sb-row {{ request()->routeIs('admin.dashboard*') ? 'sb-on' : '' }}">
            <i class="bi bi-grid-1x2 sb-ico"></i><span>Dashboard</span>
        </a>
        @endif
        @if($can('contacts'))
        <span class="sb-section-label">Leads</span>
        @endif
        @if($can('contacts'))
        <a href="{{ route('admin.contacts.index') }}" class="sb-row {{ request()->routeIs('admin.contacts*') ? 'sb-on' : '' }}">
            <i class="bi bi-person-lines-fill sb-ico"></i><span>Contact Messages</span>
        </a>
        @endif

        @if($can('blog'))
        <span class="sb-section-label">Website &amp; Content</span>
        @endif
        @if($can('blog'))
        <a href="{{ route('admin.content.blog.index') }}" class="sb-row {{ request()->routeIs('admin.content.blog*', 'admin.content.categories*') ? 'sb-on' : '' }}">
            <i class="bi bi-journal-text sb-ico"></i><span>Blog &amp; Categories</span>
        </a>
        @endif

        @if($can('settings_website', 'settings_email', 'users'))
        <span class="sb-section-label">System &amp; Settings</span>
        @endif
        @if($can('settings_website'))
        <a href="{{ route('admin.settings.website') }}" class="sb-row {{ request()->routeIs('admin.settings.website*') ? 'sb-on' : '' }}">
            <i class="bi bi-sliders sb-ico"></i><span>Website Settings</span>
        </a>
        @endif
        @if($can('settings_email'))
        <a href="{{ route('admin.settings.email') }}" class="sb-row {{ request()->routeIs('admin.settings.email*') ? 'sb-on' : '' }}">
            <i class="bi bi-envelope-at sb-ico"></i><span>Email Settings</span>
        </a>
        @endif
        @if($can('users'))
        <div class="sb-group {{ $usersOpen ? 'sb-group-open' : '' }}">
            <button class="sb-row {{ $usersOpen ? 'sb-on' : '' }}" onclick="toggleSbGroup(this)" type="button" aria-expanded="{{ $usersOpen ? 'true' : 'false' }}">
                <i class="bi bi-person-gear sb-ico"></i><span>Users &amp; Roles</span>
                <div class="sb-right"><i class="bi bi-chevron-right sb-chev"></i></div>
            </button>
            <div class="sb-kids">
                <a href="{{ route('admin.users.index') }}" class="sb-kid {{ request()->routeIs('admin.users.index', 'admin.users.edit') ? 'sb-kid-on' : '' }}">All Users</a>
                <a href="{{ route('admin.users.create') }}" class="sb-kid {{ request()->routeIs('admin.users.create') ? 'sb-kid-on' : '' }}">Add User</a>
                <a href="{{ route('admin.roles.index') }}" class="sb-kid {{ request()->routeIs('admin.roles*') ? 'sb-kid-on' : '' }}">Roles &amp; Permissions</a>
            </div>
        </div>
        @endif

    </nav>

    <div class="sb-foot">
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="sb-web-btn">
            <i class="bi bi-globe2"></i><span>View website</span><i class="bi bi-arrow-up-right"></i>
        </a>
    </div>
</div>

<script>
    function toggleSbGroup(btn) {
        var open = btn.closest('.sb-group').classList.toggle('sb-group-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function toggleSidebar() {
        var sidebar = document.querySelector('.sidebar');
        var overlay = document.querySelector('.sidebar-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'sidebar-overlay';
            overlay.addEventListener('click', toggleSidebar);
            document.body.appendChild(overlay);
        }
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active', sidebar.classList.contains('open'));
        document.body.classList.toggle('sb-drawer-open', sidebar.classList.contains('open'));
    }
</script>
