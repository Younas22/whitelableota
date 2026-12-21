{{-- SECTION 15 — Blog & resources (latest published posts) --}}
@php
    $topics = ['Travel Technology', 'OTA Business Guides', 'Flight & Hotel Booking', 'API Integrations', 'Travel Business Automation'];
    $lead = $posts->first();
    $rest = $posts->slice(1);
@endphp
<section id="resources" class="scroll-mt-24 bg-white py-20 lg:py-28" aria-labelledby="blog-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-reveal>
            <div class="max-w-2xl">
                <p class="eyebrow">Resources</p>
                <h2 id="blog-title" class="section-title mt-5">Insights for the Future of Travel Technology.</h2>
            </div>
            <a href="{{ route('blog') }}" class="btn btn-md btn-secondary self-start lg:self-auto">View all articles <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
        </div>

        <ul class="no-scrollbar -mx-5 mt-8 flex gap-2 overflow-x-auto px-5 lg:mx-0 lg:flex-wrap lg:px-0" data-reveal>
            @foreach($topics as $t)
            <li class="shrink-0"><a href="{{ route('blog', ['search' => $t]) }}" rel="nofollow" class="chip !px-4 !py-2 !text-sm transition hover:border-ink hover:bg-ink hover:text-white">{{ $t }}</a></li>
            @endforeach
        </ul>

        @if($lead)
        <div class="mt-10 grid gap-5 lg:grid-cols-12" data-stagger>
            <article class="group relative overflow-hidden rounded-3xl bg-ink text-white lg:col-span-7" data-reveal>
                <a href="{{ route('blog.details', $lead->slug) }}" class="flex h-full flex-col">
                    <div class="relative grid place-items-center overflow-hidden bg-ink" style="aspect-ratio:1200/630"><i data-lucide="layers" class="size-10" style="color:rgba(255,255,255,.2)"></i>
                        @if($lead->featured_image)
                        <img src="{{ asset('public/' . $lead->featured_image) }}" alt="{{ $lead->title }}" loading="lazy" decoding="async" width="1200" height="630" onerror="this.remove()" class="absolute inset-0 size-full" style="object-fit:contain">
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-7 sm:p-8">
                        <p class="flex items-center gap-3 text-xs text-white/60">
                            @if($lead->category)<span class="rounded-md bg-brand px-2 py-0.5 font-semibold text-ink">{{ $lead->category->name }}</span>@endif
                            {{ optional($lead->published_at)->format('M j, Y') }}
                        </p>
                        <h3 class="mt-4 font-display text-2xl leading-snug font-bold sm:text-3xl">{{ $lead->title }}</h3>
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand">Read article <i data-lucide="arrow-up-right" class="size-4"></i></span>
                    </div>
                </a>
            </article>

            <div class="grid gap-5 lg:col-span-5">
                @foreach($rest as $post)
                <article class="group rounded-3xl border border-ink/10 bg-white transition hover:border-ink hover:shadow-lift" data-reveal>
                    <a href="{{ route('blog.details', $post->slug) }}" class="grid h-full grid-cols-[112px_1fr] items-center gap-5 p-4 sm:grid-cols-[150px_1fr]">
                        <div class="relative grid place-items-center overflow-hidden rounded-2xl bg-ink" style="aspect-ratio:1200/630"><i data-lucide="layers" class="size-7" style="color:rgba(255,255,255,.2)"></i>
                            @if($post->featured_image)
                            <img src="{{ asset('public/' . $post->featured_image) }}" alt="{{ $post->title }}" loading="lazy" decoding="async" width="300" height="158" onerror="this.remove()" class="absolute inset-0 size-full" style="object-fit:contain">
                            @endif
                        </div>
                        <div class="flex flex-col justify-center py-1">
                            <p class="text-xs text-ink/55">@if($post->category)<span class="font-semibold text-ink">{{ $post->category->name }}</span> · @endif{{ optional($post->published_at)->format('M j, Y') }}</p>
                            <h3 class="mt-2 line-clamp-3 font-display text-lg leading-snug font-bold">{{ $post->title }}</h3>
                        </div>
                    </a>
                </article>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
