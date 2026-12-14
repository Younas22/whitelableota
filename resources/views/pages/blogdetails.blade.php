@extends('common.layout')
@section('content')
@php
    $site = config('whitelabel');
    $url = route('blog.details', $post->slug);
    $shareText = rawurlencode($post->title);
    $shareUrl = rawurlencode($url);
    $authorName = trim($post->author->full_name ?? '') ?: config('app.name') . ' Team';
    $initials = collect(explode(' ', $authorName))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
    $readMins = $post->reading_time ?: max(1, (int) ceil(str_word_count(strip_tags((string) $post->content)) / 220));
    $wa = wlo_whatsapp_url('Hi! I read "' . $post->title . '" and would like a quote for ' . config('app.name') . '.');
    $share = [
        ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $shareUrl, 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.75h4v11H3v-11Zm6.5 0h3.8v1.5h.06c.53-1 1.83-2.06 3.77-2.06 4.03 0 4.77 2.65 4.77 6.1v5.46h-4v-4.84c0-1.16-.02-2.64-1.6-2.64-1.62 0-1.86 1.26-1.86 2.56v4.92h-4v-11Z'],
        ['X', 'https://twitter.com/intent/tweet?text=' . $shareText . '&url=' . $shareUrl, 'M17.53 3H20.6l-6.7 7.66L21.8 21h-6.18l-4.84-6.33L5.24 21H2.17l7.17-8.2L1.76 3h6.33l4.38 5.79L17.53 3Zm-1.08 16.18h1.7L7.18 4.73H5.36l11.09 14.45Z'],
        ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $shareUrl, 'M14 8.5V6.6c0-.85.2-1.3 1.53-1.3H17.5V2h-2.86C11.24 2 10 3.68 10 6.5v2H7.5v3.3H10V22h4V11.8h2.92l.39-3.3H14Z'],
        ['WhatsApp', 'https://wa.me/?text=' . $shareText . '%20' . $shareUrl, 'M12 2a10 10 0 0 0-8.66 15l-1.3 4.76 4.88-1.28A10 10 0 1 0 12 2Zm5.8 14.2c-.24.68-1.42 1.3-1.95 1.34-.5.05-.97.23-3.28-.68-2.78-1.1-4.54-3.95-4.68-4.13-.13-.18-1.12-1.49-1.12-2.84s.7-2.02.96-2.3a1 1 0 0 1 .73-.34h.53c.17 0 .4-.06.62.48.24.56.8 1.94.86 2.08.07.14.12.3.02.48-.1.18-.14.3-.28.46l-.42.48c-.14.14-.28.3-.12.58.16.28.72 1.19 1.55 1.92 1.07.95 1.96 1.25 2.24 1.39.28.14.44.12.6-.07.17-.19.7-.82.88-1.1.19-.28.37-.23.63-.14.26.1 1.63.77 1.91.91.28.14.47.21.53.33.07.12.07.68-.17 1.36Z'],
    ];
@endphp

{{-- Reading progress --}}
<div class="fixed inset-x-0 top-0 z-[70] h-1 bg-transparent" aria-hidden="true">
    <div class="h-full w-0 bg-brand transition-[width] duration-100" data-read-progress></div>
</div>

<div data-article>
{{-- ===== Article header ===== --}}
<header class="relative overflow-hidden bg-white">
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[30%] bg-cream lg:block" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-5 pt-10 pb-12 lg:px-8 lg:pt-14 lg:pb-16">
        <nav aria-label="Breadcrumb" class="text-sm text-ink/55" data-reveal>
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ route('home') }}" class="hover:text-ink">Home</a></li>
                <li aria-hidden="true"><i data-lucide="chevron-down" class="size-3.5 -rotate-90"></i></li>
                <li><a href="{{ route('blog') }}" class="hover:text-ink">Blog</a></li>
                @if($post->category)
                <li aria-hidden="true"><i data-lucide="chevron-down" class="size-3.5 -rotate-90"></i></li>
                <li><a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="hover:text-ink">{{ $post->category->name }}</a></li>
                @endif
            </ol>
        </nav>

        <div class="mt-8 max-w-4xl" data-stagger>
            @if($post->category)
            <a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="inline-flex rounded-lg bg-brand px-3 py-1 text-xs font-bold text-ink" data-reveal>{{ $post->category->name }}</a>
            @endif
            <h1 class="mt-5 font-display text-[2.1rem] leading-[1.1] font-extrabold tracking-[-0.025em] text-ink sm:text-5xl lg:text-[3.4rem]" data-reveal>{{ $post->title }}</h1>
            @if($post->excerpt)
            <p class="mt-6 max-w-3xl text-lg leading-relaxed text-ink/70" data-reveal>{{ $post->excerpt }}</p>
            @endif

            <div class="mt-8 flex flex-wrap items-center justify-between gap-6 border-t border-ink/10 pt-6" data-reveal>
                <div class="flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-full bg-ink font-display text-sm font-extrabold text-brand" aria-hidden="true">{{ $initials }}</span>
                    <div>
                        <p class="font-semibold text-ink">{{ $authorName }}</p>
                        <p class="flex flex-wrap items-center gap-x-3 text-sm text-ink/55">
                            <span>{{ optional($post->published_at)->format('M j, Y') }}</span>
                            <span class="inline-flex items-center gap-1"><i data-lucide="clock" class="size-3.5"></i>{{ $readMins }} min read</span>
                            <span class="inline-flex items-center gap-1"><i data-lucide="trending-up" class="size-3.5"></i>{{ number_format($post->views_count) }} reads</span>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2" aria-label="Share this article">
                    @foreach($share as [$name, $href, $path])
                    <a href="{{ $href }}" target="_blank" rel="noopener" aria-label="Share on {{ $name }}"
                       class="grid size-10 place-items-center rounded-xl border border-ink/15 bg-white text-ink transition hover:-translate-y-0.5 hover:border-ink">
                        <svg viewBox="0 0 24 24" class="size-4 fill-current" aria-hidden="true"><path d="{{ $path }}"/></svg>
                    </a>
                    @endforeach
                    <button type="button" data-copy-link="{{ $url }}" aria-label="Copy link"
                            class="inline-flex h-10 items-center gap-2 rounded-xl border border-ink/15 bg-white px-3 text-sm font-semibold transition hover:border-ink">
                        <i data-lucide="link" class="size-4"></i><span data-copy-label>Copy link</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ===== Featured image ===== --}}
@if($post->featured_image)
<div class="mx-auto max-w-7xl px-5 lg:px-8" data-reveal>
    <div class="relative overflow-hidden rounded-[2rem] bg-cream">
        <img src="{{ asset('public/' . $post->featured_image) }}" alt="{{ $post->title }}" width="1600" height="900" fetchpriority="high" decoding="async"
             onerror="this.closest('div').parentElement.remove()" class="max-h-[560px] w-full object-cover">
    </div>
</div>
@endif

{{-- ===== Body: TOC · article · quote card ===== --}}
<section class="bg-white py-12 lg:py-16">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 lg:grid-cols-12 lg:px-8">

        {{-- Table of contents (desktop) --}}
        <aside class="hidden lg:col-span-3 lg:block" aria-label="Table of contents">
            <div class="sticky top-28 rounded-3xl border border-ink/10 bg-white p-5" data-toc-wrap hidden>
                <p class="flex items-center justify-between text-xs font-semibold tracking-[0.14em] text-ink/55 uppercase">
                    In this article <span class="font-display text-sm tracking-normal text-ink" data-read-pct>0%</span>
                </p>
                <div class="mt-3 h-1 rounded-full bg-cream"><div class="h-1 w-0 rounded-full bg-brand" data-read-bar></div></div>
                <nav class="mt-4 max-h-[60vh] overflow-y-auto pr-1" data-toc></nav>
            </div>
        </aside>

        {{-- Article --}}
        <div class="min-w-0 lg:col-span-6">
            {{-- Table of contents (mobile) --}}
            <details class="group mb-8 rounded-2xl border border-ink/10 bg-cream lg:hidden" data-toc-wrap hidden>
                <summary class="flex cursor-pointer list-none items-center justify-between p-4 font-display font-bold">
                    In this article <i data-lucide="chevron-down" class="size-5 transition group-open:rotate-180"></i>
                </summary>
                <nav class="border-t border-ink/10 px-4 pb-4" data-toc></nav>
            </details>

            <article class="article-body" data-article-body>
                {!! $post->rendered_content !!}
            </article>

            @if($post->tags && $post->tags->count())
            <div class="mt-10 flex flex-wrap items-center gap-2 border-t border-ink/10 pt-6">
                <span class="mr-1 text-sm font-semibold text-ink/60">Tags:</span>
                @foreach($post->tags as $tag)
                <a href="{{ route('blog', ['search' => $tag->name]) }}" rel="nofollow" class="chip !px-3 !py-1.5 transition hover:border-ink">#{{ $tag->name }}</a>
                @endforeach
            </div>
            @endif

            {{-- Author box --}}
            <div class="mt-10 flex gap-4 rounded-3xl bg-cream p-6">
                <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-ink font-display text-lg font-extrabold text-brand" aria-hidden="true">{{ $initials }}</span>
                <div>
                    <p class="text-xs font-semibold tracking-[0.14em] text-ink/50 uppercase">Written by</p>
                    <p class="mt-1 font-display text-lg font-bold">{{ $authorName }}</p>
                    <p class="mt-1 text-sm text-ink/65">Insights from the {{ config('app.name') }} team on travel technology, booking platforms and running an online travel business.</p>
                </div>
            </div>

            {{-- In-article pricing CTA --}}
            <div class="mt-10 overflow-hidden rounded-[2rem] bg-ink p-7 text-white sm:p-9">
                <p class="eyebrow text-white/60">Launch your own OTA</p>
                <h2 class="mt-4 font-display text-2xl leading-tight font-extrabold tracking-tight sm:text-3xl">Get the platform behind this article — one-time price, full source code.</h2>
                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    @foreach($site['plans'] as $plan)
                    <a href="{{ route('home') }}#consultation" data-track="pricing" data-track-label="Choose {{ $plan['name'] }}" data-track-location="blog-post"
                       class="group rounded-2xl p-4 transition hover:-translate-y-0.5 {{ $plan['popular'] ? 'bg-brand text-ink' : 'border border-white/15 hover:border-brand' }}">
                        <p class="text-sm font-semibold {{ $plan['popular'] ? 'text-ink/75' : 'text-white/70' }}">{{ $plan['name'] }}</p>
                        <p class="mt-1 font-display text-2xl font-extrabold">${{ number_format($plan['price']) }}</p>
                        <p class="text-xs {{ $plan['popular'] ? 'text-ink/65' : 'text-white/50' }}"><s>${{ number_format($plan['was']) }}</s> · one-time</p>
                    </a>
                    @endforeach
                </div>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('home') }}#consultation" class="btn btn-md btn-primary" data-track="cta" data-track-label="Get Your Platform Quote" data-track-location="blog-post">Get Your Platform Quote <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
                    @if($wa)
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-md btn-ghost-light" data-track="whatsapp" data-track-location="blog-post"><i data-lucide="message-circle" class="size-4 text-brand"></i> Ask on WhatsApp</a>
                    @else
                    <a href="{{ route('home') }}#pricing" class="btn btn-md btn-ghost-light">Compare packages</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sticky quote card (desktop) --}}
        <aside class="hidden lg:col-span-3 lg:block" aria-label="Get a quote">
            <div class="sticky top-28 grid gap-4">
                <div class="rounded-3xl bg-ink p-6 text-white">
                    <span class="grid size-11 place-items-center rounded-xl bg-brand text-ink"><i data-lucide="rocket" class="size-5"></i></span>
                    <p class="mt-4 font-display text-xl leading-snug font-bold">Ready to launch your own travel platform?</p>
                    <ul class="mt-4 grid gap-2 text-sm text-white/70">
                        @foreach(['One-time purchase', 'Full source code', 'Flights, hotels, tours & visa'] as $p)
                        <li class="flex items-center gap-2"><i data-lucide="check" class="size-4 text-brand"></i>{{ $p }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-4 text-sm text-white/60">From <span class="font-display text-lg font-extrabold text-white">${{ number_format($site['plans'][0]['price']) }}</span> · save 20%</p>
                    <a href="{{ route('home') }}#consultation" class="btn btn-md btn-primary mt-5 w-full" data-track="cta" data-track-label="Get Your Platform Quote" data-track-location="blog-sidebar">Get a Quote <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
                    <a href="{{ route('home') }}#consultation" class="mt-3 block text-center text-sm font-semibold text-white/80 underline decoration-brand underline-offset-4 hover:text-white" data-choose-package="Live Demo" data-track="demo" data-track-location="blog-sidebar">or request a live demo</a>
                </div>
                <a href="{{ route('blog') }}" class="flex items-center justify-between rounded-2xl border border-ink/10 p-4 text-sm font-semibold transition hover:border-ink">
                    All articles <i data-lucide="arrow-right" class="size-4 text-brand"></i>
                </a>
            </div>
        </aside>
    </div>
</section>

{{-- ===== Comments (approved only) ===== --}}
@if($post->comments->count())
<section class="border-t border-ink/10 bg-white py-14" aria-labelledby="comments-title">
    <div class="mx-auto max-w-3xl px-5">
        <h2 id="comments-title" class="font-display text-2xl font-bold">Comments <span class="text-ink/45">({{ $post->comments->count() }})</span></h2>
        <ul class="mt-6 grid gap-4">
            @foreach($post->comments as $comment)
            @php $cName = $comment->author_name ?: 'Reader'; @endphp
            <li class="flex gap-4 rounded-2xl border border-ink/10 p-5">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-cream font-display text-sm font-extrabold" aria-hidden="true">{{ mb_strtoupper(mb_substr($cName, 0, 1)) }}</span>
                <div class="min-w-0">
                    <p class="flex flex-wrap items-center gap-x-3 text-sm"><span class="font-semibold text-ink">{{ $cName }}</span><span class="text-ink/50">{{ $comment->created_at?->format('M j, Y') }}</span></p>
                    <p class="mt-1.5 leading-relaxed text-ink/75">{{ $comment->content }}</p>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- ===== Related articles ===== --}}
@if($relatedPosts->count())
<section class="bg-cream py-16 lg:py-20" aria-labelledby="related-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-reveal>
            <div>
                <p class="eyebrow">Keep reading</p>
                <h2 id="related-title" class="mt-4 font-display text-3xl font-bold tracking-tight">Related articles</h2>
            </div>
            <a href="{{ route('blog') }}" class="btn btn-md btn-secondary self-start sm:self-auto">View all articles <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
            @include('common.blog-cards', ['blogs' => $relatedPosts])
        </div>
    </div>
</section>
@endif
</div>

{{-- Mobile quote bar --}}
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-ink/10 bg-white/95 p-3 backdrop-blur lg:hidden" role="region" aria-label="Get a quote">
    <div class="mx-auto flex max-w-md gap-2">
        <a href="{{ route('home') }}#consultation" class="btn btn-md btn-primary flex-1" data-track="cta" data-track-label="Get Your Platform Quote" data-track-location="blog-sticky-mobile">Get Your Quote <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
        @if($wa)
        <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-md btn-dark" data-track="whatsapp" data-track-location="blog-sticky-mobile" aria-label="Chat on WhatsApp"><i data-lucide="message-circle" class="size-5 text-brand"></i></a>
        @endif
    </div>
</div>
<div class="h-20 lg:hidden" aria-hidden="true"></div>
@endsection
