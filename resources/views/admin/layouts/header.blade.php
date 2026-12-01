@php
    $hdrUser = auth()->user();
    $hdrName = trim($hdrUser->full_name ?? '') ?: 'Admin User';
    $hdrFirst = trim($hdrUser->first_name ?? '') ?: 'Admin';
    $hdrInitials = collect(explode(' ', $hdrName))->filter()->map(fn ($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('');
    $hdrRole = $hdrUser->roleLabel();
    $hdrTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES) ?: 'Dashboard';
    $hdrIsDashboard = request()->routeIs('admin.dashboard*');
    $hdrCan = fn (string ...$k) => $hdrUser->canAccess(...$k);
    // First crumb = the user's home section (Dashboard for most roles)
    $hdrHomeKey = collect($hdrUser->allowedModules())->first();
    $hdrHomeUrl = $hdrUser->homeUrl() ?? url('/');
    $hdrHomeLabel = $hdrHomeKey ? config("admin_modules.modules.$hdrHomeKey.label") : 'Home';
    $hdrNewMessages = $hdrCan('contacts')
        ? \Illuminate\Support\Facades\Cache::remember('admin_header_new_messages', 60, fn () => \App\Models\Contact::where('status', 'new')->count())
        : 0;
@endphp
<header class="adm-header">
    <div class="adm-header-left">
        <button class="adm-menu-btn d-lg-none" type="button" onclick="toggleSidebar()" aria-label="Open menu">
            <i class="bi bi-list"></i>
        </button>
        <div class="adm-header-text">
            <h1 class="adm-header-title">{{ $hdrTitle }}</h1>
            @if($hdrIsDashboard)
                <span class="adm-header-sub">Welcome back, {{ $hdrFirst }} — here's what's happening today.</span>
            @else
                <nav aria-label="breadcrumb" class="adm-crumbs">
                    <a href="{{ $hdrHomeUrl }}">{{ $hdrHomeLabel }}</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>{{ $hdrTitle }}</span>
                </nav>
            @endif
        </div>
    </div>

    <div class="adm-header-right">
        @stack('header-actions')

        @if($hdrCan('contacts'))
        <a href="{{ route('admin.contacts.index') }}" class="adm-icon-btn" title="Contact messages" aria-label="{{ $hdrNewMessages }} unread messages">
            <i class="bi bi-chat-left-text"></i>
            @if($hdrNewMessages)<span class="adm-dot-count">{{ $hdrNewMessages > 99 ? '99+' : $hdrNewMessages }}</span>@endif
        </a>
        @endif

        {{-- Profile --}}
        <div class="dropdown">
            <a href="#" class="adm-user-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="adm-user-avatar">
                    @if($hdrUser->profile_image)
                        <img src="{{ $hdrUser->profile_image_url }}" alt="" class="adm-user-img"
                             onerror="this.replaceWith(document.createTextNode('{{ $hdrInitials }}'))">
                    @else
                        {{ $hdrInitials }}
                    @endif
                </div>
                <div class="adm-user-info">
                    <span class="adm-user-name">{{ $hdrName }}</span>
                    <span class="adm-user-role">{{ $hdrRole }}</span>
                </div>
                <i class="bi bi-chevron-down adm-user-chevron"></i>
            </a>

            <ul class="dropdown-menu dropdown-menu-end adm-dropdown">
                <li class="adm-dd-header">
                    <div class="adm-dd-avatar">{{ $hdrInitials }}</div>
                    <div>
                        <div class="adm-dd-name">{{ $hdrName }}</div>
                        <div class="adm-dd-role">{{ $hdrUser->email }}</div>
                    </div>
                </li>
                <li><div class="adm-dd-sep"></div></li>
                @if($hdrCan('settings_website', 'settings_email', 'users'))
                @if($hdrCan('settings_website'))<li><a class="adm-dd-item" href="{{ route('admin.settings.website') }}"><i class="bi bi-sliders"></i> Website settings</a></li>@endif
                @if($hdrCan('settings_email'))<li><a class="adm-dd-item" href="{{ route('admin.settings.email') }}"><i class="bi bi-envelope-at"></i> Email settings</a></li>@endif
                @if($hdrCan('users'))<li><a class="adm-dd-item" href="{{ route('admin.users.index') }}"><i class="bi bi-person-gear"></i> Users &amp; roles</a></li>@endif
                <li><div class="adm-dd-sep"></div></li>
                @endif
                <li>
                    <a class="adm-dd-item adm-dd-logout" href="#"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
