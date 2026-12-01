{{-- SECTION 03 — Trust & business statistics (About anchor) --}}
<section id="about" class="scroll-mt-24 border-y border-ink/10 bg-white py-20 lg:py-24" aria-labelledby="stats-title">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-4" data-reveal>
            <p class="eyebrow">About WhiteLabelOTA</p>
            <h2 id="stats-title" class="section-title mt-5">Technology Built for Travel Businesses.</h2>
            <p class="mt-5 text-ink/70">
                We build the booking technology that lets travel companies sell under their own brand —
                and we stay with them after launch.
            </p>
        </div>
        <div class="grid grid-cols-2 lg:col-span-8 lg:grid-cols-4" data-stagger>
            @foreach($site['stats'] as $i => $s)
            <div class="border-ink/10 py-6 pr-4 {{ $i % 2 ? 'pl-6 border-l' : '' }} {{ $i > 1 ? 'border-t lg:border-t-0' : '' }} lg:border-l lg:pl-6 {{ $i === 0 ? 'lg:border-l-0 lg:pl-0' : '' }}" data-reveal>
                <p class="font-display text-5xl font-extrabold tracking-tight text-ink sm:text-6xl">{{ $s['value'] }}<span class="text-brand {{ preg_match('/[a-z]/i', $s['suffix']) ? 'ml-1 text-[0.45em] tracking-normal' : '' }}">{{ trim($s['suffix']) }}</span></p>
                <p class="mt-3 text-sm font-semibold text-ink">{{ $s['label'] }}</p>
                <p class="mt-1 text-sm text-ink/60">{{ $s['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
