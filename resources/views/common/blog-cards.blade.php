{{-- Blog grid cards — used by /blogs, related posts and the "Load more" endpoint (blog.load-more). --}}
@foreach($blogs as $blog)
@php $cardMins = max(1, (int) ceil(str_word_count(strip_tags((string) $blog->content)) / 220)); @endphp
<article class="blog-card group relative flex flex-col overflow-hidden rounded-3xl border border-ink/10 bg-white transition duration-300 hover:-translate-y-1 hover:border-ink hover:shadow-lift" data-reveal>
    <a href="{{ route('blog.details', $blog->slug) }}" class="relative grid place-items-center overflow-hidden bg-ink" style="aspect-ratio:1200/630" tabindex="-1" aria-hidden="true">
        <i data-lucide="layers" class="size-9" style="color:rgba(255,255,255,.2)"></i>
        @if($blog->featured_image)
        <img src="{{ asset('public/' . $blog->featured_image) }}" alt="{{ $blog->title }}" loading="lazy" decoding="async" width="1200" height="630" onerror="this.remove()"
             class="absolute inset-0 size-full" style="object-fit:contain">
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6">
        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ink/55">
            @if($blog->category)
            <span class="rounded-md bg-cream px-2 py-0.5 font-semibold text-ink">{{ $blog->category->name }}</span>
            @endif
            <span class="inline-flex items-center gap-1.5"><i data-lucide="calendar" class="size-3.5"></i>{{ optional($blog->published_at)->format('M j, Y') }}</span>
            <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="size-3.5"></i>{{ $cardMins }} min read</span>
        </p>
        <h3 class="mt-3 font-display text-lg leading-snug font-bold text-ink">
            <a href="{{ route('blog.details', $blog->slug) }}" class="after:absolute after:inset-0 focus-visible:underline focus-visible:decoration-brand focus-visible:outline-none">{{ $blog->title }}</a>
        </h3>
        @if($blog->excerpt)
        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-ink/65">{{ $blog->excerpt }}</p>
        @endif
        <span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-semibold text-ink">
            Read article <i data-lucide="arrow-up-right" class="size-4 text-brand transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
        </span>
    </div>
</article>
@endforeach
