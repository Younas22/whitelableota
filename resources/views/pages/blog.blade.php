@extends('common.layout')
@section('content')
@php
    $activeCategory = request('category', 'all');
    $search = trim((string) request('search', ''));
    $filtering = $activeCategory !== 'all' || $search !== '';
    $activeName = optional($categories->firstWhere('slug', $activeCategory))->name;
@endphp

{{-- ===== Hero ===== --}}
<section class="relative overflow-hidden bg-white" aria-labelledby="blog-hero-title">
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[38%] bg-cream lg:block" aria-hidden="true"></div>
    <svg class="pointer-events-none absolute top-10 right-[8%] hidden size-[360px] text-ink/10 lg:block" viewBox="0 0 400 400" fill="none" aria-hidden="true">
        <circle cx="200" cy="200" r="198" stroke="currentColor" stroke-dasharray="2 8"/>
        <circle cx="200" cy="200" r="130" stroke="currentColor" stroke-dasharray="2 8"/>
    </svg>

    <div class="relative mx-auto grid max-w-7xl gap-12 px-5 pt-14 pb-16 lg:grid-cols-12 lg:items-center lg:px-8 lg:pt-20 lg:pb-20">
        <div class="lg:col-span-7" data-stagger>
            <p class="eyebrow" data-reveal>Blog & Resources</p>
            <h1 id="blog-hero-title" class="mt-6 font-display text-[2.4rem] leading-[1.05] font-extrabold tracking-[-0.03em] text-ink sm:text-5xl xl:text-6xl" data-reveal>
                Insights for the Future of <span class="relative inline-block">Travel Technology.<svg class="absolute -bottom-2 left-0 h-3 w-full text-brand" viewBox="0 0 300 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9c60-6 180-8 296-3" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg></span>
            </h1>
            <p class="mt-7 max-w-xl text-base leading-relaxed text-ink/70 sm:text-lg" data-reveal>
                Guides on launching and growing an online travel business — booking technology, supplier APIs, and the operations behind a modern OTA.
            </p>

            <form action="{{ route('blog') }}" method="GET" role="search" class="mt-9 flex max-w-xl items-center gap-2 rounded-2xl border border-ink/15 bg-white p-2 shadow-soft transition focus-within:border-ink focus-within:ring-4 focus-within:ring-brand/20" data-reveal>
                @if($activeCategory !== 'all')<input type="hidden" name="category" value="{{ $activeCategory }}">@endif
                <label for="blog-search" class="sr-only">Search articles</label>
                <i data-lucide="search" class="ml-3 size-5 shrink-0 text-ink/45"></i>
                <input id="blog-search" type="search" name="search" value="{{ $search }}" placeholder="Search articles…" autocomplete="off"
                       class="min-w-0 flex-1 bg-transparent px-1 py-2.5 text-[0.95rem] text-ink placeholder:text-ink/40 focus:outline-none">
                <button type="submit" class="btn btn-md btn-dark shrink-0">Search</button>
            </form>
        </div>

        {{-- Stats --}}
        <div class="lg:col-span-5" data-reveal>
            <div class="grid grid-cols-3 gap-3 lg:ml-auto lg:max-w-sm lg:grid-cols-1">
                @foreach([['layers', number_format($stats['total_posts']), 'Articles'], ['trending-up', number_format($stats['total_views']), 'Total reads'], ['compass', $stats['total_categories'], 'Topics']] as $i => $s)
                <div class="rounded-2xl p-4 sm:p-5 {{ $i === 0 ? 'bg-ink text-white' : 'border border-ink/10 bg-white' }} lg:flex lg:items-center lg:gap-4">
                    <span class="hidden size-11 shrink-0 place-items-center rounded-xl lg:grid {{ $i === 0 ? 'bg-brand text-ink' : 'bg-cream text-ink' }}"><i data-lucide="{{ $s[0] }}" class="size-5"></i></span>
                    <div>
                        <p class="font-display text-2xl font-extrabold sm:text-3xl">{{ $s[1] }}</p>
                        <p class="text-xs font-semibold sm:text-sm {{ $i === 0 ? 'text-white/60' : 'text-ink/55' }}">{{ $s[2] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===== Category filter ===== --}}
<nav class="sticky top-[72px] z-30 border-y border-ink/10 bg-white/95 backdrop-blur" aria-label="Blog categories">
    <ul class="no-scrollbar mx-auto flex max-w-7xl gap-2 overflow-x-auto px-5 py-3 lg:px-8">
        <li class="shrink-0">
            <a href="{{ route('blog', array_filter(['search' => $search ?: null])) }}" @if($activeCategory === 'all') aria-current="page" @endif
               class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition {{ $activeCategory === 'all' ? 'border-ink bg-ink text-white' : 'border-ink/10 bg-white text-ink hover:border-ink' }}">
                All posts <span class="{{ $activeCategory === 'all' ? 'text-brand' : 'text-ink/45' }}">{{ $stats['total_posts'] }}</span>
            </a>
        </li>
        @foreach($categories as $cat)
        @php $on = $activeCategory === $cat->slug; @endphp
        <li class="shrink-0">
            <a href="{{ route('blog', array_filter(['category' => $cat->slug, 'search' => $search ?: null])) }}" @if($on) aria-current="page" @endif
               class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition {{ $on ? 'border-ink bg-ink text-white' : 'border-ink/10 bg-white text-ink hover:border-ink' }}">
                {{ $cat->name }} <span class="{{ $on ? 'text-brand' : 'text-ink/45' }}">{{ $cat->posts_count }}</span>
            </a>
        </li>
        @endforeach
    </ul>
</nav>

<section class="bg-white py-14 lg:py-20" aria-label="Articles">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        {{-- Active filter summary --}}
        @if($filtering)
        <div class="mb-10 flex flex-col justify-between gap-4 rounded-2xl bg-cream p-5 sm:flex-row sm:items-center" data-reveal>
            <p class="text-ink/75">
                <span class="font-display text-lg font-bold text-ink">{{ $blogs->total() }} {{ \Illuminate\Support\Str::plural('article', $blogs->total()) }}</span>
                @if($search !== '') for “<span class="font-semibold text-ink">{{ $search }}</span>”@endif
                @if($activeName) in <span class="font-semibold text-ink">{{ $activeName }}</span>@endif
            </p>
            <a href="{{ route('blog') }}" class="btn btn-sm btn-secondary self-start sm:self-auto"><i data-lucide="x" class="size-4"></i> Clear filters</a>
        </div>
        @endif

        {{-- Featured article --}}
        @if($featuredPost && !$filtering && $blogs->currentPage() === 1)
        <article class="group relative mb-14 grid overflow-hidden rounded-[2rem] bg-ink text-white lg:grid-cols-12" data-reveal>
            <div class="relative grid place-items-center overflow-hidden bg-ink lg:col-span-7" style="aspect-ratio:1200/630;align-self:center">
                <i data-lucide="layers" class="size-12" style="color:rgba(255,255,255,.2)"></i>
                @if($featuredPost->featured_image)
                <img src="{{ asset('public/' . $featuredPost->featured_image) }}" alt="{{ $featuredPost->title }}" width="1200" height="630" decoding="async" fetchpriority="high" onerror="this.remove()"
                     class="absolute inset-0 size-full" style="object-fit:contain">
                @endif
            </div>
            <div class="flex flex-col p-7 sm:p-10 lg:col-span-5">
                <p class="flex flex-wrap items-center gap-3 text-xs text-white/60">
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-brand px-2.5 py-1 font-semibold text-ink"><i data-lucide="star" class="size-3.5 fill-current"></i>Featured</span>
                    @if($featuredPost->category)<span class="font-semibold text-white">{{ $featuredPost->category->name }}</span>@endif
                    <span>{{ optional($featuredPost->published_at)->format('M j, Y') }}</span>
                </p>
                <h2 class="mt-5 font-display text-2xl leading-snug font-bold sm:text-3xl">
                    <a href="{{ route('blog.details', $featuredPost->slug) }}" class="after:absolute after:inset-0 focus-visible:underline focus-visible:decoration-brand focus-visible:outline-none">{{ $featuredPost->title }}</a>
                </h2>
                @if($featuredPost->excerpt)
                <p class="mt-4 line-clamp-4 leading-relaxed text-white/65">{{ $featuredPost->excerpt }}</p>
                @endif
                <span class="mt-auto inline-flex items-center gap-2 pt-8 font-semibold text-brand">
                    Read the full article <i data-lucide="arrow-right" class="size-5 transition group-hover:translate-x-1"></i>
                </span>
            </div>
        </article>
        @endif

        @if($blogs->count())
            @unless($filtering)
            <div class="mb-8 flex items-end justify-between gap-4" data-reveal>
                <h2 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Latest articles</h2>
            </div>
            @endunless

            <div id="blogGrid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
                @include('common.blog-cards', ['blogs' => $blogs])
            </div>

            @if($blogs->hasMorePages())
            <div class="mt-12 flex flex-col items-center gap-3" data-load-more-wrap>
                <button type="button" class="btn btn-lg btn-secondary"
                        data-load-more
                        data-url="{{ route('blog.load-more') }}"
                        data-page="{{ $blogs->currentPage() }}"
                        data-category="{{ $activeCategory }}"
                        data-search="{{ $search }}"
                        data-exclude-featured="{{ $featuredPost && !$filtering ? 1 : 0 }}">
                    <span class="btn-label inline-flex items-center gap-2">Load more articles <i data-lucide="plus" class="size-4"></i></span>
                </button>
                <p class="text-sm text-ink/55" data-load-more-status aria-live="polite">Showing {{ $blogs->count() }} of {{ $blogs->total() }}</p>
                <noscript>{{ $blogs->withQueryString()->links() }}</noscript>
            </div>
            @endif
        @else
            <div class="mx-auto max-w-lg rounded-3xl border border-dashed border-ink/20 px-8 py-16 text-center" data-reveal>
                <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-cream"><i data-lucide="search" class="size-6 text-ink/60"></i></span>
                <h2 class="mt-5 font-display text-2xl font-bold">No articles found</h2>
                <p class="mt-2 text-ink/65">Try another keyword or browse all topics.</p>
                <a href="{{ route('blog') }}" class="btn btn-md btn-dark mt-7">View all articles <i data-lucide="arrow-right" class="btn-arrow size-4 text-brand"></i></a>
            </div>
        @endif
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="bg-white pb-20 lg:pb-24" aria-labelledby="blog-cta-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] bg-ink px-7 py-12 text-white sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-10" data-reveal>
            <div class="pointer-events-none absolute -right-20 -bottom-36 hidden size-60 rounded-full bg-brand xl:block" aria-hidden="true"></div>
            <div class="relative max-w-2xl">
                <p class="eyebrow text-white/60">Ready to launch?</p>
                <h2 id="blog-cta-title" class="mt-4 font-display text-3xl leading-tight font-extrabold tracking-tight sm:text-4xl">Turn these ideas into your own OTA.</h2>
                <p class="mt-3 text-white/65">Talk to an OTA expert about modules, suppliers and the right package for your business.</p>
            </div>
            <div class="relative mt-8 flex shrink-0 flex-col gap-3 sm:flex-row lg:mt-0 xl:mr-28">
                <a href="{{ route('home') }}#consultation" class="btn btn-lg btn-primary" data-magnetic>Talk to an Expert <i data-lucide="arrow-right" class="btn-arrow size-5"></i></a>
                <a href="{{ route('home') }}#pricing" class="btn btn-lg btn-ghost-light">View pricing</a>
            </div>
        </div>
    </div>
</section>
@endsection
