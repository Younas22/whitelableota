@extends('common.layout')
@section('content')
@php
    $site = config('whitelabel');
    $url = route('blog.details', $post->slug);
    $shareText = rawurlencode($post->title);
    $shareUrl = rawurlencode($url);
    $authorName = trim($post->author->full_name ?? '') ?: config('app.name') . ' Team';
    $initials = collect(explode(' ', $authorName))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
    $readMins = max(1, (int) ceil(str_word_count(strip_tags((string) $post->content)) / 220));
    $updatedAt = $post->updated_at && $post->published_at && $post->updated_at->gt($post->published_at->copy()->addDay()) ? $post->updated_at : null;
    $wa = wlo_whatsapp_url('Hi! I read "' . $post->title . '" and would like a quote for ' . config('app.name') . '.');
    $share = [
        ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $shareUrl, 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.75h4v11H3v-11Zm6.5 0h3.8v1.5h.06c.53-1 1.83-2.06 3.77-2.06 4.03 0 4.77 2.65 4.77 6.1v5.46h-4v-4.84c0-1.16-.02-2.64-1.6-2.64-1.62 0-1.86 1.26-1.86 2.56v4.92h-4v-11Z'],
        ['X', 'https://twitter.com/intent/tweet?text=' . $shareText . '&url=' . $shareUrl, 'M17.53 3H20.6l-6.7 7.66L21.8 21h-6.18l-4.84-6.33L5.24 21H2.17l7.17-8.2L1.76 3h6.33l4.38 5.79L17.53 3Zm-1.08 16.18h1.7L7.18 4.73H5.36l11.09 14.45Z'],
        ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $shareUrl, 'M14 8.5V6.6c0-.85.2-1.3 1.53-1.3H17.5V2h-2.86C11.24 2 10 3.68 10 6.5v2H7.5v3.3H10V22h4V11.8h2.92l.39-3.3H14Z'],
        ['WhatsApp', 'https://wa.me/?text=' . $shareText . '%20' . $shareUrl, 'M12 2a10 10 0 0 0-8.66 15l-1.3 4.76 4.88-1.28A10 10 0 1 0 12 2Zm5.8 14.2c-.24.68-1.42 1.3-1.95 1.34-.5.05-.97.23-3.28-.68-2.78-1.1-4.54-3.95-4.68-4.13-.13-.18-1.12-1.49-1.12-2.84s.7-2.02.96-2.3a1 1 0 0 1 .73-.34h.53c.17 0 .4-.06.62.48.24.56.8 1.94.86 2.08.07.14.12.3.02.48-.1.18-.14.3-.28.46l-.42.48c-.14.14-.28.3-.12.58.16.28.72 1.19 1.55 1.92 1.07.95 1.96 1.25 2.24 1.39.28.14.44.12.6-.07.17-.19.7-.82.88-1.1.19-.28.37-.23.63-.14.26.1 1.63.77 1.91.91.28.14.47.21.53.33.07.12.07.68-.17 1.36Z'],
    ];
@endphp

<style>
    /* ===== Blog detail layout (self-contained so it does not depend on a Tailwind rebuild) ===== */
    .bd-hero { display: grid; gap: 2.5rem; align-items: center; }
    .bd-hero-media { position: relative; }
    .bd-hero-media .bd-frame { position: relative; overflow: hidden; border-radius: 1.75rem; background: var(--color-ink); aspect-ratio: 1200 / 630; box-shadow: 0 30px 60px -30px rgba(36,36,36,.45); }
    .bd-hero-media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; }
    .bd-facts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1rem; }
    .bd-fact { border-radius: 1rem; background: #fff; border: 1px solid rgba(36,36,36,.08); padding: .8rem 1rem; }
    .bd-fact b { display: block; font-family: var(--font-display, inherit); font-size: 1.05rem; color: var(--color-ink); }
    .bd-fact span { font-size: .75rem; color: rgba(36,36,36,.55); }
    .bd-title { font-size: clamp(2rem, 1.4rem + 2.2vw, 3rem); line-height: 1.12; }
    @media (min-width: 1024px) {
        .bd-hero { grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 3.5rem; }
    }

    .bd-body { display: grid; gap: 2.5rem; }
    .bd-main { min-width: 0; max-width: 780px; width: 100%; }
    .bd-side { display: none; }
    @media (min-width: 1024px) {
        .bd-body { grid-template-columns: 290px minmax(0, 1fr); gap: 4rem; }
        .bd-side { display: block; }
    }
    @media (min-width: 1280px) {
        .bd-body { grid-template-columns: 300px minmax(0, 1fr); gap: 5rem; }
    }
    .bd-sticky { position: sticky; top: 6.5rem; display: grid; gap: 1rem; }

    /* Table of contents */
    .bd-toc { border-radius: 1.5rem; background: var(--color-cream); padding: 1.25rem 1.1rem 1rem; }
    .bd-toc-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: 0 .35rem; }
    .bd-toc-title { display: flex; align-items: center; gap: .5rem; font-family: var(--font-display, inherit); font-weight: 800; font-size: 1rem; color: var(--color-ink); }
    .bd-toc-pct { font-size: .75rem; font-weight: 700; color: var(--color-ink); background: #fff; border-radius: 999px; padding: .2rem .6rem; }
    .bd-toc-bar { margin: .85rem .35rem 0; height: 4px; border-radius: 999px; background: rgba(36,36,36,.08); overflow: hidden; }
    .bd-toc-bar > div { height: 100%; width: 0; border-radius: 999px; background: var(--color-brand); transition: width .15s; }
    .bd-toc nav { position: relative; margin-top: .85rem; max-height: calc(100vh - 13rem); overflow-y: auto; scrollbar-width: none; padding-right: .1rem; }
    .bd-toc nav::-webkit-scrollbar { display: none; }
    .bd-toc ol { list-style: none; margin: 0; padding: 0; counter-reset: bdtoc; display: grid; gap: .15rem; }
    .bd-toc li { margin: 0; }
    .bd-toc nav.bd-more { -webkit-mask-image: linear-gradient(#000 85%, transparent); mask-image: linear-gradient(#000 85%, transparent); }
    .bd-toc .toc-link { display: flex; gap: .6rem; align-items: flex-start; border: 0; border-radius: .75rem; padding: .5rem .6rem; font-size: .875rem; line-height: 1.4; color: rgba(36,36,36,.68); text-decoration: none; transition: background .15s, color .15s; }
    .bd-toc .toc-link:not(.is-sub)::before { counter-increment: bdtoc; content: counter(bdtoc, decimal-leading-zero); flex: none; min-width: 1.6rem; font-size: .72rem; font-weight: 700; line-height: 1.6; color: rgba(36,36,36,.35); }
    .bd-toc .toc-link.is-sub { padding: .3rem .6rem .3rem 2.75rem; font-size: .8rem; position: relative; }
    .bd-toc .toc-link.is-sub::before { content: ""; position: absolute; left: 2.05rem; top: .8rem; width: 5px; height: 5px; border-radius: 999px; background: rgba(36,36,36,.25); }
    .bd-toc .toc-link:hover { background: rgba(255,255,255,.7); color: var(--color-ink); }
    .bd-toc .toc-link.is-active { background: #fff; color: var(--color-ink); font-weight: 600; box-shadow: 0 6px 16px -10px rgba(36,36,36,.35); }
    .bd-toc .toc-link.is-active::before { color: var(--color-brand); }
    .bd-toc .toc-link.is-sub.is-active::before { background: var(--color-brand); }

    /* Mobile TOC */
    .bd-mtoc { border-radius: 1.25rem; background: var(--color-cream); }
    .bd-mtoc summary { display: flex; align-items: center; justify-content: space-between; cursor: pointer; list-style: none; padding: 1rem 1.15rem; font-family: var(--font-display, inherit); font-weight: 800; }
    .bd-mtoc summary::-webkit-details-marker { display: none; }
    .bd-mtoc nav { padding: 0 .6rem .8rem; }
    .bd-mtoc ol { list-style: none; margin: 0; padding: 0; counter-reset: bdtoc; }
    .bd-mtoc .toc-link { display: flex; gap: .6rem; border: 0; border-radius: .7rem; padding: .5rem .6rem; font-size: .9rem; color: rgba(36,36,36,.72); }
    .bd-mtoc .toc-link:not(.is-sub)::before { counter-increment: bdtoc; content: counter(bdtoc, decimal-leading-zero); flex: none; min-width: 1.6rem; font-size: .75rem; font-weight: 700; color: var(--color-brand); line-height: 1.7; }
    .bd-mtoc .toc-link.is-sub { padding-left: 2.8rem; font-size: .82rem; }

    /* Compact sidebar CTA */
    .bd-cta { border-radius: 1.5rem; background: var(--color-ink); color: #fff; padding: 1.25rem; }
    .bd-cta p.t { font-family: var(--font-display, inherit); font-weight: 800; font-size: 1.05rem; line-height: 1.3; }
    .bd-cta p.s { margin-top: .35rem; font-size: .8rem; color: rgba(255,255,255,.6); }

    /* Reading comfort */
    .bd-main .article-body { font-size: 1.1rem; line-height: 1.85; }
    .bd-main .article-body table { display: block; width: 100%; overflow-x: auto; }
</style>

<script>
    (function () {
        var ticking = false;
        function syncToc() {
            ticking = false;
            var hs = document.querySelectorAll('[data-article-body] h2[id], [data-article-body] h3[id]');
            if (!hs.length) return;
            var cur = hs[0];
            for (var i = 0; i < hs.length; i++) { if (hs[i].getBoundingClientRect().top < 140) cur = hs[i]; else break; }
            document.querySelectorAll('.toc-link').forEach(function (l) { l.classList.toggle('is-active', l.getAttribute('href') === '#' + cur.id); });
            var act = document.querySelector('.bd-toc .toc-link.is-active');
            if (!act) return;
            var n = act.closest('nav'), top = act.offsetTop - n.scrollTop;
            if (top < 0 || top > n.clientHeight - 48) n.scrollTo({ top: act.offsetTop - n.clientHeight / 3, behavior: 'smooth' });
            n.classList.toggle('bd-more', n.scrollTop + n.clientHeight < n.scrollHeight - 4);
        }
        document.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(syncToc); } }, { passive: true });
        window.addEventListener('load', syncToc);
    })();
</script>

{{-- Reading progress --}}
<div class="fixed inset-x-0 top-0 z-[70] h-1 bg-transparent" aria-hidden="true">
    <div class="h-full w-0 bg-brand transition-[width] duration-100" data-read-progress></div>
</div>

<div data-article>
{{-- ===== Article header: text + featured image side by side ===== --}}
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
                <li><a href="{{ route('blog', ['category' => $post->category->slug]) }}" rel="nofollow" class="hover:text-ink">{{ $post->category->name }}</a></li>
                @endif
            </ol>
        </nav>

        <div class="bd-hero mt-8">
            <div data-stagger>
                @if($post->category)
                <a href="{{ route('blog', ['category' => $post->category->slug]) }}" rel="nofollow" class="inline-flex rounded-lg bg-brand px-3 py-1 text-xs font-bold text-ink" data-reveal>{{ $post->category->name }}</a>
                @endif
                <h1 class="bd-title mt-5 font-display font-extrabold tracking-[-0.025em] text-ink" data-reveal>{{ $post->title }}</h1>
                @if($post->excerpt)
                <p class="mt-6 text-lg leading-relaxed text-ink/70" data-reveal>{{ $post->excerpt }}</p>
                @endif

                <div class="mt-8 flex flex-wrap items-center justify-between gap-5 border-t border-ink/10 pt-6" data-reveal>
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-full bg-ink font-display text-sm font-extrabold text-brand" aria-hidden="true">{{ $initials }}</span>
                        <div>
                            <p class="font-semibold text-ink">{{ $authorName }}</p>
                            <p class="text-sm text-ink/55">{{ optional($post->published_at)->format('M j, Y') }}@if($updatedAt) · Updated {{ $updatedAt->format('M j, Y') }}@endif</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2" aria-label="Share this article">
                        @foreach($share as [$name, $href, $path])
                        <a href="{{ $href }}" target="_blank" rel="noopener nofollow" aria-label="Share on {{ $name }}"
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

            <div class="bd-hero-media" data-reveal>
                @if($post->featured_image)
                <div class="bd-frame">
                    <img src="{{ asset('public/' . $post->featured_image) }}" alt="{{ $post->title }}" width="1200" height="630" fetchpriority="high" decoding="async"
                         onerror="this.closest('.bd-frame').remove()">
                </div>
                @endif
                <div class="bd-facts">
                    <div class="bd-fact"><b>{{ $readMins }} min</b><span>Reading time</span></div>
                    <div class="bd-fact"><b>{{ number_format(max(1, (int) $post->views_count)) }}</b><span>Reads</span></div>
                    <div class="bd-fact"><b>{{ $post->category->name ?? 'Guide' }}</b><span>Topic</span></div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ===== Body: sidebar (TOC + quote) · article ===== --}}
<section class="bg-white py-12 lg:py-16">
    <div class="bd-body mx-auto max-w-7xl px-5 lg:px-8">

        {{-- Sidebar (desktop) --}}
        <aside class="bd-side" aria-label="Table of contents">
                <div class="bd-cta mb-6">
                    <p class="t">Launch your own travel platform</p>
                    <p class="s">One-time price · full source code · from ${{ number_format($site['plans'][0]['price']) }}</p>
                    <a href="{{ route('home') }}#consultation" class="btn btn-md btn-primary mt-4 w-full" data-track="cta" data-track-label="Get Your Platform Quote" data-track-location="blog-sidebar">Get a Quote <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
                    <a href="{{ route('home') }}#consultation" class="mt-3 block text-center text-sm font-semibold text-white/80 underline decoration-brand underline-offset-4 hover:text-white" data-choose-package="Live Demo" data-track="demo" data-track-location="blog-sidebar">or request a live demo</a>
                </div>
            <div class="bd-sticky">
                <div class="bd-toc" data-toc-wrap hidden>
                    <div class="bd-toc-head">
                        <p class="bd-toc-title">On this page</p>
                        <span class="bd-toc-pct" data-read-pct>0%</span>
                    </div>
                    <div class="bd-toc-bar"><div data-read-bar></div></div>
                    <nav data-toc></nav>
                </div>
            </div>
        </aside>

        {{-- Article --}}
        <div class="bd-main">
            {{-- Table of contents (mobile) --}}
            <details class="bd-mtoc group mb-8 lg:hidden" data-toc-wrap hidden>
                <summary>
                    <span>On this page</span>
                    <i data-lucide="chevron-down" class="size-5 transition group-open:rotate-180"></i>
                </summary>
                <nav data-toc></nav>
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
