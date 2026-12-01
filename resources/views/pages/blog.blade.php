@extends('common.layout')
@section('content')

<style>
    body { font-family: 'Inter', sans-serif; }

    .fp-grad-text {
        color: #2563eb;
    }

    /* Badge */
    .fp-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a;
        padding: 5px 13px; border-radius: 100px; font-size: .7rem; font-weight: 700; letter-spacing: .03em;
    }

    /* Hero */
    .bl-hero {
        background: linear-gradient(150deg, #f0f5ff 0%, #ffffff 55%, #eef2ff 100%);
        padding: 32px 0 24px; position: relative; overflow: hidden;
    }
    .bl-dot-grid {
        position: absolute; inset: 0;
        background-image: radial-gradient(circle, rgba(30,58,138,.12) 1px, transparent 1px);
        background-size: 36px 36px; opacity: .22; pointer-events: none;
    }
    .bl-hero-bg {
        position: absolute; inset: 0;
        background-image: url('{{ url("public/assets/images/main/features-hero-bg.png") }}');
        background-repeat: no-repeat;
        background-position: center 60%;
        background-size: cover;
    }
    .bl-hero-scrim {
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at center, rgba(255,255,255,.6) 0%, rgba(255,255,255,.25) 50%, rgba(255,255,255,0) 78%);
    }
    @media (max-width: 767px) {
        .bl-hero-bg, .bl-hero-scrim { display: none; }
    }

    /* Search */
    .bl-search-wrap { position: relative; max-width: 480px; margin: 0 auto 20px; }
    .bl-search-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #c3cfe8; font-size: .82rem; }
    .bl-search {
        width: 100%; background: #fff; border: 1.5px solid #e0e7ff; border-radius: 10px;
        padding: 9px 16px 9px 38px; font-size: .82rem; color: #374151; outline: none;
        transition: border-color .18s;
    }
    .bl-search:focus { border-color: #2563eb; }

    /* Category pills */
    .bl-cat-pill {
        display: inline-flex; align-items: center;
        background: #fff; border: 1px solid #e0e7ff; color: #374151;
        padding: 5px 14px; border-radius: 100px; font-size: .72rem; font-weight: 600;
        cursor: pointer; transition: all .18s; outline: none;
    }
    .bl-cat-pill:hover, .bl-cat-pill.active {
        background: #2563eb; color: #fff; border-color: #2563eb;
    }

    /* Buttons */
    .fp-btn-primary {
        display: inline-flex; align-items: center; gap: 6px;
        background: #2563eb; color: #fff;
        padding: 10px 24px; border-radius: 0; font-weight: 700; font-size: .82rem;
        text-decoration: none; transition: all .2s; border: none; cursor: pointer;
        box-shadow: 0 4px 14px -2px rgba(37,99,235,.35);
    }
    .fp-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 22px -2px rgba(37,99,235,.48); color: #fff; }
    .fp-btn-outline {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fff; border: 1.5px solid #2563eb; color: #2563eb;
        padding: 9px 22px; border-radius: 0; font-weight: 700; font-size: .82rem;
        text-decoration: none; transition: all .2s; cursor: pointer;
    }
    .fp-btn-outline:hover { background: #eff6ff; }

    /* Stats */
    .bl-stat-card {
        background: #fff; border: 1px solid #e5e9f5; border-radius: 12px;
        padding: 16px; text-align: center;
        box-shadow: 0 4px 20px rgba(37,99,235,.06);
    }
    .bl-stat-num { font-size: 1.4rem; font-weight: 800; }
    .bl-stat-label { color: #6b7280; font-size: .72rem; font-weight: 600; margin-top: 3px; }

    /* Featured */
    .bl-featured {
        background: #fff; border: 1px solid #e5e9f5; border-radius: 14px;
        box-shadow: 0 4px 20px rgba(37,99,235,.06);
        border-left: 4px solid #2563eb; overflow: hidden;
    }

    /* Blog card */
    .bl-card {
        background: #fff; border: 1px solid #e5e9f5; border-radius: 14px;
        box-shadow: 0 4px 20px rgba(37,99,235,.06); overflow: hidden;
        transition: transform .22s, box-shadow .22s, border-color .22s;
        position: relative; display: flex; flex-direction: column;
    }
    .bl-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: #2563eb;
        border-radius: 14px 14px 0 0; opacity: 0; transition: opacity .22s;
    }
    .bl-card:hover { transform: translateY(-4px); box-shadow: 0 16px 48px rgba(37,99,235,.12); border-color: #c7d8fd; }
    .bl-card:hover::before { opacity: 1; }

    .bl-card-img-wrap { position: relative; }
    .bl-card-img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px 10px 0 0; display: block; }
    .bl-card-cat {
        position: absolute; top: 10px; left: 10px;
        background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a;
        padding: 3px 10px; border-radius: 100px; font-size: .64rem; font-weight: 700;
    }
    .bl-card-body { padding: 14px 16px 16px; display: flex; flex-direction: column; flex: 1; }
    .bl-card-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; font-size: .68rem; color: #9ca3af; margin-bottom: 8px; }
    .bl-card-meta i { color: #c3cfe8; }
    .bl-card-title { font-size: .88rem; font-weight: 800; color: #111827; margin-bottom: 6px; line-height: 1.4; }
    .bl-card-title a { color: inherit; text-decoration: none; }
    .bl-card-title a:hover { color: #2563eb; }
    .bl-card-excerpt { font-size: .74rem; color: #6b7280; line-height: 1.55; margin-bottom: 14px; flex: 1; }
    .bl-card-footer { display: flex; align-items: center; justify-content: space-between; }
    .bl-author { display: flex; align-items: center; gap: 8px; }
    .bl-author-img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
    .bl-author-name { font-size: .72rem; font-weight: 700; color: #111827; }
    .bl-author-title { font-size: .65rem; color: #9ca3af; }
    .bl-more-link {
        color: #2563eb; font-weight: 700; font-size: .74rem; text-decoration: none;
        display: inline-flex; align-items: center; gap: 4px; transition: transform .18s;
    }
    .bl-more-link:hover { transform: translateX(2px); color: #1e3a8a; }

    /* Newsletter */
    .bl-newsletter {
        background: #2563eb;
        border-radius: 18px; padding: 40px 32px; max-width: 42rem;
        margin: 0 auto 52px; text-align: center;
    }
    .bl-nl-input {
        flex: 1; background: #fff; border: none; border-radius: 9px;
        padding: 10px 16px; font-size: .82rem; color: #374151; outline: none;
    }
    .bl-nl-btn {
        background: #fff; color: #1e3a8a; border: none; border-radius: 9px;
        padding: 10px 22px; font-weight: 800; font-size: .82rem; cursor: pointer;
        transition: background .18s; white-space: nowrap;
    }
    .bl-nl-btn:hover { background: #eff6ff; }

    /* Blog grid layout */
    .bl-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
    @media (min-width: 640px)  { .bl-grid { grid-template-columns: repeat(2,1fr); } }
    @media (min-width: 1024px) { .bl-grid { grid-template-columns: repeat(3,1fr); } }
</style>

<!-- Hero -->
<section class="bl-hero">
    <div class="bl-hero-bg"></div>
    <div class="bl-hero-scrim"></div>
    <div class="bl-dot-grid"></div>
    <div class="max-w-6xl mx-auto px-4 text-center" style="position:relative;z-index:1;">
        <div class="fp-badge mb-4">
            <i class="fas fa-compass"></i> Travel Insights
        </div>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-900 mb-3 leading-snug">
            Blog &amp; Insights. <span class="fp-grad-text">Stay Ahead.</span>
        </h1>
        <p class="text-sm text-gray-500 mb-6 max-w-xl mx-auto leading-relaxed">
            Stay ahead with expert tips, industry trends, and actionable strategies to grow your flight booking business.
        </p>

        <!-- Search Bar -->
        <div class="bl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search articles..." class="bl-search">
        </div>

        <!-- Category Filters -->
        <div class="flex flex-wrap justify-center gap-2" id="categoryFilters">
            <button onclick="filterByCategory('all')" class="bl-cat-pill category-filter active">
                All Posts
            </button>
        </div>
    </div>
</section>

<!-- Posts Section -->
<section class="py-10 bg-white">
    <div class="max-w-6xl mx-auto px-4">

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10" id="blogStats">
            <div class="bl-stat-card">
                <div class="bl-stat-num fp-grad-text">{{ $stats['total_posts'] ?? 0 }}</div>
                <div class="bl-stat-label">Total Articles</div>
            </div>
            <div class="bl-stat-card">
                <div class="bl-stat-num fp-grad-text">{{ number_format($stats['total_views'] ?? 0) }}</div>
                <div class="bl-stat-label">Total Views</div>
            </div>
            <div class="bl-stat-card">
                <div class="bl-stat-num fp-grad-text">{{ $stats['total_categories'] ?? 0 }}</div>
                <div class="bl-stat-label">Categories</div>
            </div>
        </div>

        <!-- Featured Post -->
        @if(isset($featuredPost))
        <div class="mb-12">
            <div class="text-center mb-5">
                <span class="fp-badge"><i class="fas fa-star" style="color:#f59e0b;"></i> Featured Article</span>
            </div>
            <div class="bl-featured">
                <div class="grid lg:grid-cols-2 gap-0 items-center">
                    <div class="p-6 lg:p-8">
                        <span class="fp-badge mb-3" style="display:inline-flex;">
                            {{ $featuredPost->category->name ?? 'Featured' }}
                        </span>
                        <h3 class="text-lg font-extrabold text-gray-900 mb-2 leading-snug">{{ $featuredPost->title }}</h3>
                        <p class="text-xs text-gray-500 mb-5 leading-relaxed">{{ $featuredPost->excerpt }}</p>
                        <div class="flex items-center mb-5 gap-3">
                            <img src="{{ asset('public/assets/images/team/ali-hasan-seo.png') }}"
                                 alt="{{ $featuredPost->author->full_name ?? 'Author' }}" class="w-9 h-9 rounded-full object-cover">
                            <div>
                                <div class="font-bold text-xs text-gray-900">{{ $featuredPost->author->full_name ?? 'Travelbookingpanel Team' }}</div>
                                <div class="text-xs text-gray-400">{{ $featuredPost->published_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                        <a href="/{{ $featuredPost->slug }}" class="fp-btn-primary">
                            Read Full <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="p-4 lg:p-6">
                        <img src="{{ asset('public/' . $featuredPost->featured_image) }}"
                             alt="{{ $featuredPost->title }}"
                             class="w-full h-auto rounded-xl shadow-md object-cover" style="max-height:260px;">
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Blog Grid -->
        <div id="blogGrid" class="bl-grid mb-10">
            @foreach($blogs as $blog)
            <article class="bl-card blog-card" data-category="{{ $blog->category->slug ?? 'general' }}">
                <div class="bl-card-img-wrap">
                    <img src="{{ asset('public/' . $blog->featured_image) }}"
                         alt="{{ $blog->title }}" class="bl-card-img">
                    <span class="bl-card-cat">{{ $blog->category->name ?? 'General' }}</span>
                </div>
                <div class="bl-card-body">
                    <div class="bl-card-meta">
                        <i class="fas fa-calendar"></i>
                        <span>{{ $blog->published_at->format('F d, Y') }}</span>
                        <span>•</span>
                        <i class="fas fa-clock"></i>
                        <span>{{ $blog->read_time ?? '5' }} min</span>
                        <span>•</span>
                        <i class="fas fa-eye"></i>
                        <span>{{ $blog->views_count ?? 0 }}</span>
                    </div>
                    <h2 class="bl-card-title">
                        <a href="{{ '/' . $blog->slug }}">{{ $blog->title }}</a>
                    </h2>
                    <p class="bl-card-excerpt">{{ $blog->excerpt }}</p>
                    <div class="bl-card-footer">
                        <div class="bl-author">
                            <img src="{{ asset('public/assets/images/team/ali-hasan-seo.png') }}"
                                 alt="{{ $blog->author->full_name ?? 'Author' }}" class="bl-author-img">
                            <div>
                                <div class="bl-author-name">{{ $blog->author->full_name ?? 'Travelbookingpanel Team' }}</div>
                                <div class="bl-author-title">{{ $blog->author->title ?? 'Content Writer' }}</div>
                            </div>
                        </div>
                        <a href="{{ '/' . $blog->slug }}" class="bl-more-link">
                            More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Load More -->
        @if($blogs->hasMorePages())
        <div class="text-center" id="loadMoreSection">
            <button onclick="loadMoreBlogs()" class="fp-btn-primary" style="padding:9px 24px;">
                <i class="fas fa-plus"></i> Load More
            </button>
            <p class="text-gray-400 mt-3 text-xs">Showing {{ $blogs->count() }} of {{ $blogs->total() }} articles</p>
        </div>
        @else
        <div class="text-center text-gray-500">
            <i class="fas fa-check-circle text-2xl mb-2" style="color:#22c55e;display:block;"></i>
            <p class="text-sm">All articles loaded! You're all caught up.</p>
        </div>
        @endif

        <!-- No Results -->
        <div id="noResults" class="text-center py-12 hidden">
            <i class="fas fa-search text-5xl mb-4" style="color:#dde6fb;display:block;"></i>
            <h3 class="text-base font-bold text-gray-500 mb-1">No articles found</h3>
            <p class="text-gray-400 text-sm">Try adjusting your search or filter criteria</p>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-8 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="bl-newsletter">
            <h2 class="text-lg font-extrabold text-white mb-2">Stay Updated with Latest Insights</h2>
            <p class="text-xs mb-5" style="color:rgba(255,255,255,.75);">
                Get expert travel industry tips, business strategies, and technology updates delivered weekly.
            </p>
            <div class="max-w-sm mx-auto">
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="email" placeholder="Enter your email" class="bl-nl-input">
                    <button class="bl-nl-btn">Subscribe</button>
                </div>
                <p class="text-xs mt-3" style="color:rgba(255,255,255,.55);">No spam, unsubscribe anytime</p>
            </div>
        </div>
    </div>
</section>

@endsection
