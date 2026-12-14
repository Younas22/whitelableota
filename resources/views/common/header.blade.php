@php
    $siteFavicon = \App\Models\Setting::getValue('favicon', 'branding');
    $siteFaviconUrl = $siteFavicon ? asset('public/' . $siteFavicon) : asset('public/assets/images/favicon.png');

    // Vite build (public/build/manifest.json) — the site is served from the project root,
    // so asset URLs need the public/ prefix.
    $manifestPath = public_path('build/manifest.json');
    $manifest = file_exists($manifestPath) ? json_decode(file_get_contents($manifestPath), true) : [];
    $appCss = $manifest['resources/css/app.css']['file'] ?? null;
    $appJs = $manifest['resources/js/app.js']['file'] ?? null;

    $home = route('home');
    $nav = [
        ['label' => 'Platform', 'menu' => [
            ['icon' => 'plane',       'title' => 'Flight Booking Engine', 'text' => 'GDS & NDC fares, PNR, ticketing',      'href' => $home . '#platform'],
            ['icon' => 'hotel',       'title' => 'Hotel Booking Engine',  'text' => 'Global inventory & instant vouchers',  'href' => $home . '#platform'],
            ['icon' => 'map',         'title' => 'Tour Management',       'text' => 'Packages, departures & itineraries',   'href' => $home . '#platform'],
            ['icon' => 'moon-star',   'title' => 'Umrah Management',      'text' => 'Packages, groups & documents',         'href' => $home . '#platform'],
            ['icon' => 'file-check-2','title' => 'Visa Processing',       'text' => 'Applications, status & documents',     'href' => $home . '#platform'],
            ['icon' => 'smartphone',  'title' => 'Mobile App',            'text' => 'Your brand on iOS & Android',          'href' => $home . '#mobile'],
        ]],
        ['label' => 'Solutions', 'menu' => [
            ['icon' => 'store',           'title' => 'Customer Website', 'text' => 'Branded B2C booking storefront',   'href' => $home . '#solutions'],
            ['icon' => 'layout-dashboard','title' => 'Admin Panel',      'text' => 'Run the whole business',           'href' => $home . '#solutions'],
            ['icon' => 'briefcase',       'title' => 'Agent Panel',      'text' => 'B2B bookings & markups',           'href' => $home . '#solutions'],
            ['icon' => 'user-round',      'title' => 'Customer Panel',   'text' => 'Bookings, history & profile',      'href' => $home . '#solutions'],
        ]],
        ['label' => 'Integrations', 'href' => $home . '#integrations'],
        ['label' => 'Pricing',      'href' => $home . '#pricing'],
        ['label' => 'Resources', 'menu' => [
            ['icon' => 'layers',  'title' => 'Blog',          'text' => 'Guides & travel-tech insights', 'href' => route('blog')],
            ['icon' => 'compass', 'title' => 'How It Works',  'text' => 'From idea to launch',           'href' => $home . '#how-it-works'],
            ['icon' => 'sparkles','title' => 'FAQ',           'text' => 'Answers to common questions',   'href' => $home . '#faq'],
        ]],
        ['label' => 'About Us', 'href' => $home . '#about'],
        ['label' => 'Contact',  'href' => route('contact')],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seo['title'] ?? config('app.name') }}</title>
    <meta name="description" content="{{ $seo['description'] ?? '' }}">
    @if(!empty($seo['keywords']))<meta name="keywords" content="{{ $seo['keywords'] }}">@endif
    <meta property="og:title" content="{{ $seo['title'] ?? config('app.name') }}">
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}">
    <meta property="og:image" content="{{ $seo['image'] ?? '' }}">
    <meta property="og:url" content="{{ $seo['url'] ?? url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#242424">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
    @if(!empty($seo['robots']) || request()->filled('search') || request()->filled('category'))<meta name="robots" content="{{ $seo['robots'] ?? 'noindex, follow' }}">@endif
    <link rel="icon" type="image/png" href="{{ $siteFaviconUrl }}">

    @if(isset($schema))
        @foreach($schema as $schemaBlock)
            @continue(empty($schemaBlock))
            @foreach(array_is_list($schemaBlock) ? $schemaBlock : [$schemaBlock] as $schemaItem)
                @continue(empty($schemaItem))
                <script type="application/ld+json">{!! json_encode($schemaItem, JSON_UNESCAPED_SLASHES) !!}</script>
            @endforeach
        @endforeach
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('public/assets/css/font-awesome.min.css') }}" media="print" onload="this.media='all'">
    @include('common.partials.analytics')
    @if($appCss)<link rel="stylesheet" href="{{ asset('public/build/' . $appCss) }}">@endif
    @if($appJs)<script type="module" src="{{ asset('public/build/' . $appJs) }}"></script>@endif
</head>
<body class="min-h-screen overflow-x-clip bg-white font-sans text-ink antialiased">
<a href="#main" class="sr-only z-[200] rounded-lg bg-ink px-4 py-2 text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Skip to content</a>

{{-- ===== Announcement bar ===== --}}
<div class="bg-ink text-white">
    <div class="mx-auto flex max-w-7xl items-center justify-center gap-3 px-5 py-2.5 text-center text-[0.8rem] sm:text-sm">
        <span class="hidden size-1.5 rounded-full bg-brand sm:block" aria-hidden="true"></span>
        <p><span class="font-semibold">One-time purchase.</span> <span class="text-white/70">Save 20% on every WhiteLabelOTA package.</span></p>
        <a href="{{ $home }}#pricing" class="group inline-flex shrink-0 items-center gap-1 font-semibold text-brand hover:underline">
            View pricing <i data-lucide="arrow-right" class="size-3.5 transition-transform group-hover:translate-x-0.5"></i>
        </a>
    </div>
</div>

{{-- ===== Main navigation ===== --}}
<header data-site-header class="sticky top-0 z-50 border-b border-transparent bg-white/95 backdrop-blur transition-[box-shadow,border-color] duration-300 data-scrolled:border-ink/10 data-scrolled:shadow-soft">
    <nav class="mx-auto flex h-[72px] max-w-7xl items-center justify-between gap-6 px-5 lg:px-8" aria-label="Main">
        <a href="{{ $home }}" class="shrink-0" aria-label="{{ config('app.name') }} home">
            @include('common.partials.logo-image')
        </a>

        <ul class="hidden items-center gap-7 lg:flex">
            @foreach($nav as $item)
                @if(isset($item['menu']))
                <li class="relative" data-dropdown>
                    <button type="button" class="nav-link inline-flex items-center gap-1" data-dropdown-trigger aria-expanded="false" aria-haspopup="true">
                        {{ $item['label'] }}
                        <i data-lucide="chevron-down" class="size-4 opacity-60"></i>
                    </button>
                    <div data-dropdown-menu data-open="false"
                         class="invisible absolute top-full left-1/2 z-50 w-[min(560px,90vw)] -translate-x-1/2 translate-y-2 pt-3 opacity-0 transition duration-200 data-[open=true]:visible data-[open=true]:translate-y-0 data-[open=true]:opacity-100">
                        <div class="grid gap-1 rounded-2xl border border-ink/10 bg-white p-3 shadow-lift {{ count($item['menu']) > 3 ? 'sm:grid-cols-2' : '' }}">
                            @foreach($item['menu'] as $m)
                            <a href="{{ $m['href'] }}" class="group flex items-start gap-3 rounded-xl p-3 transition hover:bg-cream focus-visible:bg-cream focus-visible:outline-none">
                                <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-cream text-ink transition group-hover:bg-ink group-hover:text-brand">
                                    <i data-lucide="{{ $m['icon'] }}" class="size-5"></i>
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-ink">{{ $m['title'] }}</span>
                                    <span class="block text-[0.8rem] text-ink/60">{{ $m['text'] }}</span>
                                </span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </li>
                @else
                <li><a href="{{ $item['href'] }}" class="nav-link">{{ $item['label'] }}</a></li>
                @endif
            @endforeach
        </ul>

        <div class="flex items-center gap-2.5">
            <a href="{{ $home }}#consultation" class="btn btn-sm btn-secondary hidden sm:inline-flex" data-choose-package="Live Demo" data-track="demo" data-track-location="nav">Live Demo</a>
            <a href="{{ $home }}#consultation" class="btn btn-sm btn-primary hidden sm:inline-flex" data-track="cta" data-track-label="Get a Quote" data-track-location="nav">Get a Quote <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
            <button type="button" class="grid size-11 place-items-center rounded-xl border border-ink/15 text-ink transition hover:border-ink lg:hidden" data-drawer-open aria-expanded="false" aria-controls="mobile-drawer" aria-label="Open menu">
                <i data-lucide="menu" class="size-5"></i>
            </button>
        </div>
    </nav>
</header>

{{-- ===== Mobile drawer ===== --}}
<div id="mobile-drawer" data-drawer data-open="false" inert class="group fixed inset-0 z-[60] lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
    <div data-drawer-close class="absolute inset-0 bg-ink/50 opacity-0 transition-opacity duration-300 group-data-[open=false]:pointer-events-none group-data-[open=true]:opacity-100"></div>
    <div class="absolute inset-y-0 right-0 flex w-[min(380px,88vw)] translate-x-full flex-col bg-white shadow-lift transition-transform duration-300 group-data-[open=true]:translate-x-0">
        <div class="flex h-[72px] items-center justify-between border-b border-ink/10 px-5">
            @include('common.partials.logo-image')
            <button type="button" data-drawer-close class="grid size-11 place-items-center rounded-xl border border-ink/15" aria-label="Close menu">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-4">
            @foreach($nav as $item)
                @if(isset($item['menu']))
                <details class="group/d border-b border-ink/10">
                    <summary class="flex cursor-pointer list-none items-center justify-between py-4 font-display text-lg font-bold">
                        {{ $item['label'] }} <i data-lucide="chevron-down" class="size-5 transition group-open/d:rotate-180"></i>
                    </summary>
                    <div class="grid gap-1 pb-4">
                        @foreach($item['menu'] as $m)
                        <a href="{{ $m['href'] }}" class="flex items-center gap-3 rounded-xl px-2 py-2.5 text-[0.95rem] font-medium hover:bg-cream">
                            <i data-lucide="{{ $m['icon'] }}" class="size-4 text-brand"></i>{{ $m['title'] }}
                        </a>
                        @endforeach
                    </div>
                </details>
                @else
                <a href="{{ $item['href'] }}" class="block border-b border-ink/10 py-4 font-display text-lg font-bold">{{ $item['label'] }}</a>
                @endif
            @endforeach
        </div>
        <div class="grid gap-3 border-t border-ink/10 p-5">
            <a href="{{ $home }}#consultation" class="btn btn-md btn-primary w-full" data-track="cta" data-track-label="Get a Quote" data-track-location="mobile-menu">Get a Quote <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
            <a href="{{ $home }}#consultation" class="btn btn-md btn-secondary w-full" data-choose-package="Live Demo" data-track="demo" data-track-location="mobile-menu">Live Demo</a>
            @if($wa = wlo_whatsapp_url())<a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-md btn-dark w-full" data-track="whatsapp" data-track-location="mobile-menu"><i data-lucide="message-circle" class="size-4 text-brand"></i> WhatsApp us</a>@endif
        </div>
    </div>
</div>
