{{-- Blog grid cards — used by /blogs and the "Load more" endpoint (blog.load-more). --}}
@foreach($blogs as $blog)
<article class="blog-card group relative flex flex-col overflow-hidden rounded-3xl border border-ink/10 bg-white transition duration-300 hover:-translate-y-1 hover:border-ink hover:shadow-lift" data-reveal>
    <a href="{{ route('blog.details', $blog->slug) }}" class="relative grid aspect-[16/10] place-items-center overflow-hidden bg-cream" tabindex="-1" aria-hidden="true">
        <i data-lucide="layers" class="size-9 text-ink/20"></i>
        @if($blog->featured_image)
        <img src="{{ asset('public/' . $blog->featured_image) }}" alt="" loading="lazy" decoding="async" width="640" height="400" onerror="this.remove()"
             class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105">
        @endif
        @if($blog->category)
        <span class="absolute top-4 left-4 rounded-lg bg-white px-2.5 py-1 text-xs font-semibold text-ink shadow-soft">{{ $blog->category->name }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6">
        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ink/55">
            <span class="inline-flex items-center gap-1.5"><i data-lucide="calendar" class="size-3.5"></i>{{ optional($blog->published_at)->format('M j, Y') }}</span>
            <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="size-3.5"></i>{{ $blog->reading_time ?: 5 }} min read</span>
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
