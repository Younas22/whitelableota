@php
    $siteLogo = \App\Models\Setting::getValue('business_logo', 'branding');
    $siteLogoUrl = $siteLogo ? asset('public/' . $siteLogo) : asset('public/assets/images/tbp.webp');
    $siteFavicon = \App\Models\Setting::getValue('favicon', 'branding');
    $siteFaviconUrl = $siteFavicon ? asset('public/' . $siteFavicon) : asset('public/assets/images/favicon.png');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seo['title'] ?? config('app.name') }}</title>
    <meta name="title" content="{{ $seo['title'] ?? '' }}">
    <meta name="description" content="{{ $seo['description'] ?? '' }}">
    <meta name="keywords" content="{{ $seo['keywords'] ?? '' }}">
    <meta property="og:title" content="{{ $seo['title'] ?? '' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}">
    <meta property="og:image" content="{{ $seo['image'] ?? '' }}">
    <meta property="og:url" content="{{ $seo['url'] ?? '' }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? '' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? '' }}">
    <meta name="twitter:image" content="{{ $seo['image'] ?? '' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if(isset($schema))
        @foreach($schema as $schemaBlock)
            @continue(empty($schemaBlock))
            @if(array_is_list($schemaBlock))
                @foreach($schemaBlock as $schemaItem)
                    @continue(empty($schemaItem))
                    <script type="application/ld+json">
                        {!! json_encode($schemaItem, JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT) !!}
                    </script>
                @endforeach
            @else
                <script type="application/ld+json">
                    {!! json_encode($schemaBlock, JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT) !!}
                </script>
            @endif
        @endforeach
    @endif
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}" />
    <link rel="preload" href="{{ asset('public/assets/css/inter-font.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="{{ asset('public/assets/css/inter-font.css') }}" rel="stylesheet"></noscript>
    @php
        $manifestPath = public_path('build/manifest.json');
        $appCss = null;
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $appCss = $manifest['resources/css/app.css']['file'] ?? null;
        }
    @endphp
    @if($appCss)
    <link rel="preload" href="{{ asset('public/build/' . $appCss) }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('public/build/' . $appCss) }}"></noscript>
    @endif
    <link rel="preload" href="{{ asset('public/assets/css/font-awesome.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="{{ asset('public/assets/css/font-awesome.min.css') }}" rel="stylesheet"></noscript>
    <link rel="icon" type="image/png" href="{{ $siteFaviconUrl }}">
<style>
        html { overflow-x: clip; }
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            max-width: 100vw;
        }
        * { box-sizing: border-box; }

        /* Blog Card Styles */
        .blog-card { transition: all 0.4s ease; overflow: hidden; }
        .blog-card:hover { transform: translateY(-10px); box-shadow: 0 30px 60px rgba(0,0,0,.15); }
        .blog-card img { transition: transform 0.4s ease; }
        .blog-card:hover img { transform: scale(1.05); }
        .blog-excerpt { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .category-badge { position: absolute; top: 1rem; left: 1rem; z-index: 10; }
        .load-more-btn { transition: all 0.3s ease; }
        .load-more-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(59,130,246,.3); }
        .search-bar:focus { box-shadow: 0 10px 25px rgba(59,130,246,.1); }
        .category-filter { transition: all 0.3s ease; }
        .category-filter:hover, .category-filter.active { background: #3b82f6; color: white; }
        @media (max-width: 768px) { .blog-grid { grid-template-columns: 1fr; } }
        @media (min-width: 769px) and (max-width: 1024px) { .blog-grid { grid-template-columns: repeat(2,1fr); } }
        @media (min-width: 1025px) { .blog-grid { grid-template-columns: repeat(3,1fr); } }

        /* Blog content */
        .blog-content h2 { font-size: 1.75rem; font-weight: 700; color: #1e3a8a; margin: 2rem 0 1rem; }
        .blog-content h3 { font-size: 1.5rem; font-weight: 600; color: #3b82f6; margin: 1.5rem 0 .75rem; }
        .blog-content ul, .blog-content ol { margin-bottom: 1.5rem; padding-left: 2rem; }
        .blog-content li { margin-bottom: .75rem; line-height: 1.7; color: #374151; font-size: 1.1rem; }
        .blog-content blockquote { border-left: 4px solid #3b82f6; background: #f8fafc; padding: 1.5rem; margin: 2rem 0; border-radius: .5rem; font-style: italic; color: #475569; }
        .share-btn { transition: all .3s ease; }
        .share-btn:hover { transform: translateY(-2px); }
        .related-card { transition: all .3s ease; }
        .related-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,.1); }

        /* Minimal site nav (placeholder until the real design) */
        .site-nav { position: sticky; top: 0; z-index: 1000; background: #fff; border-bottom: 1px solid #e5e7eb; }
        .site-nav-inner { max-width: 1200px; margin: 0 auto; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .site-brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 1.1rem; color: #111827; text-decoration: none; }
        .site-brand img { height: 36px; width: auto; }
        .site-links { display: flex; gap: 22px; }
        .site-links a { color: #374151; text-decoration: none; font-weight: 500; }
        .site-links a:hover, .site-links a.is-active { color: #2563eb; }
    </style>
</head>
<body class="bg-white min-h-screen">

<nav class="site-nav">
    <div class="site-nav-inner">
        <a href="{{ route('home') }}" class="site-brand">
            @if($siteLogo)
                <img src="{{ $siteLogoUrl }}" alt="{{ config('app.name') }}">
            @else
                {{ config('app.name') }}
            @endif
        </a>
        <div class="site-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
            <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog', 'blog.details') ? 'is-active' : '' }}">Blog</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
        </div>
    </div>
</nav>
