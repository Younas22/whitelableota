{{-- SECTION 09 — Supplier & API ecosystem: hub-and-spoke network --}}
@php
    $available = $site['ecosystem']['available'];
    $custom = $site['ecosystem']['custom'];
    $nL = count($available);
    $nR = count($custom);
@endphp
<section id="ecosystem" class="scroll-mt-24 bg-cream py-20 lg:py-28" aria-labelledby="eco-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal>
            <div class="lg:col-span-7">
                <p class="eyebrow">API ecosystem</p>
                <h2 id="eco-title" class="section-title mt-5">One Platform. Multiple Travel Connections.</h2>
            </div>
            <div class="flex flex-wrap gap-3 text-sm lg:col-span-5 lg:justify-end">
                <span class="chip"><span class="size-2 rounded-full bg-ink"></span>Available integration</span>
                <span class="chip"><span class="size-2 rounded-full border-2 border-brand"></span>Custom integration service</span>
            </div>
        </div>

        <div class="mt-14 grid items-stretch gap-8 lg:grid-cols-[1fr_minmax(260px,1.1fr)_1fr] lg:gap-0" data-reveal>
            {{-- Available today --}}
            <div>
                <p class="mb-4 text-xs font-semibold tracking-[0.14em] text-ink/55 uppercase lg:hidden">Available today</p>
                <ul class="grid gap-3 lg:flex lg:h-[520px] lg:flex-col">
                    @foreach($available as $a)
                    <li class="lg:flex lg:flex-1 lg:items-center">
                        <div class="flex w-full items-center gap-4 rounded-2xl bg-ink p-4 text-white shadow-soft transition hover:-translate-y-0.5 hover:shadow-lift">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand text-ink"><i data-lucide="{{ $a['icon'] }}" class="size-5"></i></span>
                            <span><span class="block font-display font-bold">{{ $a['name'] }}</span><span class="block text-xs text-white/60">{{ $a['text'] }}</span></span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Hub with connection lines (desktop) --}}
            <div class="relative order-first lg:order-none lg:h-[520px]">
                <svg class="absolute inset-0 hidden size-full lg:block" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                    @for($i = 0; $i < $nL; $i++)
                        <path d="M50 50 C 25 50, 20 {{ (2 * $i + 1) * 50 / $nL }}, 0 {{ (2 * $i + 1) * 50 / $nL }}" fill="none" vector-effect="non-scaling-stroke" class="stroke-ink" stroke-width="1.5"/>
                    @endfor
                    @for($i = 0; $i < $nR; $i++)
                        <path d="M50 50 C 75 50, 80 {{ (2 * $i + 1) * 50 / $nR }}, 100 {{ (2 * $i + 1) * 50 / $nR }}" fill="none" vector-effect="non-scaling-stroke" class="stroke-brand animate-dash" stroke-width="1.5" stroke-dasharray="4 6"/>
                    @endfor
                </svg>
                <div class="relative flex h-full items-center justify-center">
                    <div class="relative grid size-44 place-items-center rounded-full bg-white shadow-lift sm:size-52">
                        <span class="absolute inset-0 rounded-full bg-brand/25 animate-pulse-ring" aria-hidden="true"></span>
                        <span class="absolute inset-3 rounded-full border border-dashed border-ink/20" aria-hidden="true"></span>
                        <div class="relative text-center">
                            <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-ink text-brand"><i data-lucide="layers" class="size-6"></i></span>
                            <p class="mt-3 font-display text-base font-extrabold">Your OTA<br>Platform</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Custom integration services --}}
            <div>
                <p class="mb-4 text-xs font-semibold tracking-[0.14em] text-ink/55 uppercase lg:hidden">Custom integration services</p>
                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:flex lg:h-[520px] lg:flex-col lg:gap-0">
                    @foreach($custom as $c)
                    <li class="lg:flex lg:flex-1 lg:items-center">
                        <div class="flex w-full items-center gap-3 rounded-xl border border-dashed border-brand bg-white px-3.5 py-2.5 transition hover:border-solid hover:shadow-soft">
                            <i data-lucide="{{ $c['icon'] }}" class="size-4 shrink-0 text-ink/70"></i>
                            <span class="text-sm font-semibold">{{ $c['name'] }}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-start justify-between gap-6 rounded-3xl border border-ink/10 bg-white p-7 sm:flex-row sm:items-center" data-reveal>
            <p class="max-w-2xl text-ink/75">
                <span class="font-semibold text-ink">Need another supplier?</span>
                Integrations marked as custom are built by our team on request for your supplier contract — tell us which API you work with.
            </p>
            <a href="#consultation" class="btn btn-md btn-primary shrink-0" data-magnetic data-track="cta" data-track-label="Explore Integrations" data-track-location="ecosystem">Explore Integrations <i data-lucide="arrow-right" class="btn-arrow size-4"></i></a>
        </div>
    </div>
</section>
