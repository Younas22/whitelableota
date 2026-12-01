{{-- SECTION 04 — Global supplier integrations --}}
<section id="integrations" class="scroll-mt-24 bg-cream py-20 lg:py-24" aria-labelledby="suppliers-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end" data-reveal>
            <div>
                <p class="eyebrow">Integrations</p>
                <h2 id="suppliers-title" class="section-title mt-5 max-w-xl">Connected to the Global Travel Industry.</h2>
            </div>
            <a href="#ecosystem" class="btn btn-md btn-dark self-start md:self-auto">Explore All Integrations <i data-lucide="arrow-right" class="btn-arrow size-4 text-brand"></i></a>
        </div>

        <ul class="no-scrollbar -mx-5 mt-12 flex snap-x gap-4 overflow-x-auto px-5 pb-2 lg:mx-0 lg:grid lg:grid-cols-6 lg:overflow-visible lg:px-0" data-stagger>
            @foreach($site['suppliers'] as $s)
            <li class="group w-44 shrink-0 snap-start lg:w-auto" data-reveal>
                <div class="flex h-full flex-col rounded-2xl border border-ink/10 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-ink hover:shadow-lift">
                    <div class="flex h-14 items-center">
                        <img src="{{ asset('public/' . $s['logo']) }}" alt="{{ $s['name'] }}" loading="lazy" decoding="async"
                             class="max-h-10 w-auto max-w-[120px] object-contain opacity-70 grayscale transition duration-300 group-hover:opacity-100 group-hover:grayscale-0">
                    </div>
                    <p class="mt-5 text-sm font-semibold text-ink">{{ $s['name'] }}</p>
                    <p class="text-xs text-ink/55">{{ $s['type'] }}</p>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</section>
