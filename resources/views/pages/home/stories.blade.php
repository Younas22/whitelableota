{{-- SECTION 11 — Customer success stories.
     Only verified testimonials are published (config/whitelabel.php → testimonials).
     Until approved stories are added, the section shows who the platform is built for. --}}
@php
    $testimonials = $site['testimonials'] ?? [];
    $audiences = [
        ['building-2', 'Travel agencies',        'Move from phone and WhatsApp bookings to a branded website that sells flights and hotels 24/7.'],
        ['moon-star',  'Umrah & Hajj operators', 'Publish Umrah packages with hotels, transport and visas, and manage pilgrim groups online.'],
        ['map',        'Tour operators',         'Sell departures and itineraries online with seats, pricing and instant confirmations.'],
        ['briefcase',  'B2B consolidators',      'Give sub-agents their own panel with credit, markups and bookings under your brand.'],
        ['rocket',     'Travel startups',        'Launch an OTA with full source code instead of building a booking platform from zero.'],
    ];
@endphp
<section class="bg-cream py-20 lg:py-28" aria-labelledby="stories-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal>
            <div class="lg:col-span-7">
                <p class="eyebrow">Who it's for</p>
                <h2 id="stories-title" class="section-title mt-5">Built for Businesses That Want to Grow.</h2>
            </div>
            <p class="text-ink/70 lg:col-span-5 lg:text-lg">Different travel businesses, one platform — configured for the way each of them sells.</p>
        </div>

        @if(count($testimonials))
        <div class="mt-14 grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-stagger>
            @foreach($testimonials as $i => $t)
            <figure class="flex flex-col justify-between rounded-3xl p-7 {{ $i === 0 ? 'bg-ink text-white lg:row-span-2' : 'border border-ink/10 bg-white' }}" data-reveal>
                <blockquote class="font-display text-lg leading-relaxed font-bold">“{{ $t['quote'] }}”</blockquote>
                <figcaption class="mt-8 flex items-center gap-3">
                    @if(!empty($t['logo']))<img src="{{ asset('public/' . $t['logo']) }}" alt="{{ $t['company'] }}" class="h-8 w-auto" loading="lazy">@endif
                    <span><span class="block font-semibold">{{ $t['name'] }}</span><span class="block text-sm opacity-60">{{ $t['role'] }}, {{ $t['company'] }}</span></span>
                </figcaption>
            </figure>
            @endforeach
        </div>
        @else
        <div class="mt-14 grid gap-4 md:grid-cols-2 lg:grid-cols-6" data-stagger>
            @foreach($audiences as $i => $a)
            <article class="group flex flex-col rounded-3xl p-7 transition duration-300 hover:-translate-y-1 hover:shadow-lift {{ $i === 0 ? 'bg-ink text-white lg:col-span-3' : ($i === 1 ? 'border border-ink/10 bg-white lg:col-span-3' : 'border border-ink/10 bg-white lg:col-span-2') }}" data-reveal>
                <span class="grid size-12 place-items-center rounded-2xl {{ $i === 0 ? 'bg-brand text-ink' : 'bg-cream text-ink group-hover:bg-ink group-hover:text-brand' }} transition"><i data-lucide="{{ $a[0] }}" class="size-6"></i></span>
                <h3 class="mt-6 font-display text-2xl font-bold">{{ $a[1] }}</h3>
                <p class="mt-2 {{ $i === 0 ? 'text-white/65' : 'text-ink/65' }}">{{ $a[2] }}</p>
            </article>
            @endforeach
        </div>
        @endif
    </div>
</section>
