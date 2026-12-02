{{-- SECTION 02 — Hero: value proposition, primary quote CTA, product showcase --}}
@php
    $starter = collect($site['plans'])->first();
    $wa = wlo_whatsapp_url();
    $heroShot = ($p = config('whitelabel.screenshots.hero')) && is_file(public_path($p)) ? asset('public/' . $p) : null;
@endphp
<section class="relative overflow-hidden bg-white" aria-labelledby="hero-title" data-hero>
    {{-- geometric backdrop --}}
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[44%] bg-cream lg:block" aria-hidden="true"></div>
    <svg class="pointer-events-none absolute top-16 right-[6%] hidden size-[420px] text-ink/10 lg:block" viewBox="0 0 400 400" fill="none" aria-hidden="true">
        <circle cx="200" cy="200" r="198" stroke="currentColor" stroke-dasharray="2 8"/>
        <circle cx="200" cy="200" r="140" stroke="currentColor" stroke-dasharray="2 8"/>
    </svg>

    <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 pt-10 pb-32 lg:grid-cols-12 lg:gap-8 lg:px-8 lg:pt-16 lg:pb-36">
        {{-- Copy --}}
        <div class="lg:col-span-6 xl:col-span-5" data-stagger>
            <p class="eyebrow" data-reveal>White-label travel booking software</p>
            <h1 id="hero-title" class="mt-5 font-display text-[2.45rem] leading-[1.03] font-extrabold tracking-[-0.035em] text-ink sm:text-6xl xl:text-[4rem]" data-reveal>
                Your Travel Business.<br>
                Your Rules.<br>
                <span class="relative inline-block">
                    Your Platform.
                    <svg class="absolute -bottom-2 left-0 h-3 w-full text-brand" viewBox="0 0 300 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9c60-6 180-8 296-3" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg>
                </span>
            </h1>
            <p class="mt-6 max-w-xl text-base leading-relaxed text-ink/75 sm:text-lg" data-reveal>
                <span class="font-semibold text-ink">Built to Grow.</span>
                A ready-made, fully branded booking website and back-office for <span class="font-semibold text-ink">travel agencies, tour operators and Umrah businesses</span> —
                sell flights, hotels, tours and visas online under your own name.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center" data-reveal>
                <a href="#consultation" class="btn btn-lg btn-primary" data-magnetic data-track="cta" data-track-label="Get Your Platform Quote" data-track-location="hero">
                    <span class="btn-label">Get Your Platform Quote</span> <i data-lucide="arrow-right" class="btn-arrow size-5"></i>
                </a>
                <a href="#consultation" class="btn btn-lg btn-secondary" data-choose-package="Live Demo" data-track="demo" data-track-location="hero">View Live Demo</a>
            </div>

            <p class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-ink/70" data-reveal>
                <span>From <s class="text-ink/45">${{ number_format($starter['was']) }}</s> <span class="font-display text-base font-extrabold text-ink">${{ number_format($starter['price']) }}</span> one-time</span>
                <span class="rounded-md bg-brand px-2 py-0.5 text-xs font-bold text-ink">Save 20%</span>
                @if($wa)
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-ink underline decoration-brand decoration-2 underline-offset-4 hover:text-ink/70" data-track="whatsapp" data-track-location="hero">
                    <i data-lucide="message-circle" class="size-4 text-brand"></i> Ask on WhatsApp
                </a>
                @endif
            </p>

            <ul class="mt-8 grid grid-cols-2 gap-x-6 gap-y-3 text-sm font-medium text-ink/75 sm:flex sm:flex-wrap" data-reveal>
                @foreach(['One-time purchase', 'No monthly fees', 'Full source code', 'B2B + B2C ready'] as $p)
                <li class="flex items-center gap-2"><span class="grid size-5 shrink-0 place-items-center rounded-full bg-ink text-brand"><i data-lucide="check" class="size-3"></i></span>{{ $p }}</li>
                @endforeach
            </ul>
        </div>

        {{-- Product showcase (real screenshot when config('whitelabel.screenshots.hero') points to a file) --}}
        @if($heroShot)
        <div class="relative lg:col-span-6 xl:col-span-7" data-reveal>
            <img src="{{ $heroShot }}" alt="{{ config('app.name') }} booking website and admin panel" width="1280" height="800" fetchpriority="high"
                 class="w-full rounded-2xl border border-ink/10 shadow-lift">
        </div>
        @else
        <div class="relative lg:col-span-6 xl:col-span-7" data-parallax data-reveal>
            <div class="relative mx-auto max-w-[640px] lg:mr-0 lg:ml-auto">

                {{-- Main browser: customer booking website --}}
                <div class="relative overflow-hidden rounded-2xl border border-ink/10 bg-white shadow-lift" data-depth="0.4">
                    <div class="flex items-center gap-2 border-b border-ink/10 bg-white px-4 py-3">
                        <span class="size-2.5 rounded-full bg-ink/15"></span><span class="size-2.5 rounded-full bg-ink/15"></span><span class="size-2.5 rounded-full bg-ink/15"></span>
                        <span class="ml-3 flex flex-1 items-center gap-2 rounded-md bg-cream px-3 py-1 text-[0.7rem] text-ink/60"><i data-lucide="shield-check" class="size-3"></i>yourbrand.travel</span>
                    </div>
                    <div class="bg-ink px-5 pt-5 pb-14 sm:px-6">
                        <div class="flex items-center justify-between">
                            <span class="font-display text-sm font-extrabold text-white">your<span class="text-brand">brand</span></span>
                            <span class="hidden gap-4 text-[0.68rem] text-white/60 sm:flex"><span>Flights</span><span>Hotels</span><span>Tours</span><span>Umrah</span><span>Visa</span></span>
                        </div>
                        <p class="mt-6 max-w-[16rem] font-display text-xl leading-tight font-extrabold text-white sm:text-2xl">Where to next, Sara?</p>
                    </div>
                    <div class="relative -mt-9 px-4 pb-5 sm:px-6">
                        <div class="rounded-xl border border-ink/10 bg-white p-3 shadow-soft">
                            <div class="flex gap-1.5 text-[0.68rem] font-semibold">
                                <span class="rounded-md bg-ink px-2.5 py-1 text-white">Flights</span>
                                <span class="rounded-md px-2.5 py-1 text-ink/60">Hotels</span>
                                <span class="rounded-md px-2.5 py-1 text-ink/60">Tours</span>
                                <span class="hidden rounded-md px-2.5 py-1 text-ink/60 sm:inline">Visa</span>
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-[1fr_1fr_0.8fr_auto]">
                                <div class="rounded-lg bg-cream px-3 py-2"><p class="text-[0.6rem] text-ink/50">From</p><p class="text-xs font-semibold">Lahore (LHE)</p></div>
                                <div class="rounded-lg bg-cream px-3 py-2"><p class="text-[0.6rem] text-ink/50">To</p><p class="text-xs font-semibold">Dubai (DXB)</p></div>
                                <div class="rounded-lg bg-cream px-3 py-2"><p class="text-[0.6rem] text-ink/50">Depart</p><p class="text-xs font-semibold">12 Mar</p></div>
                                <span class="grid place-items-center rounded-lg bg-brand px-3 py-2 text-ink"><i data-lucide="search" class="size-4"></i></span>
                            </div>
                        </div>
                        <div class="mt-4 grid gap-2">
                            @foreach([['06:10', '08:45', '$412', 'Non-stop'], ['13:25', '16:05', '$389', 'Non-stop']] as $i => $r)
                            <div class="flex items-center justify-between rounded-lg border px-3 py-2.5 {{ $i === 0 ? 'border-brand bg-cream/60' : 'border-ink/10' }}">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-7 place-items-center rounded-md bg-ink text-white"><i data-lucide="plane" class="size-3.5"></i></span>
                                    <span class="text-xs font-semibold">{{ $r[0] }} → {{ $r[1] }}</span>
                                    <span class="hidden text-[0.65rem] text-ink/50 sm:inline">{{ $r[3] }}</span>
                                </div>
                                <span class="font-display text-sm font-extrabold">{{ $r[2] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Floating: revenue analytics --}}
                <div class="absolute -top-8 -left-4 hidden w-52 rounded-2xl bg-ink p-4 text-white shadow-lift sm:block lg:-left-16" data-depth="1.2">
                    <div class="flex items-center justify-between text-[0.68rem] text-white/60"><span>Revenue · this month</span><i data-lucide="trending-up" class="size-3.5 text-brand"></i></div>
                    <p class="mt-1 font-display text-2xl font-extrabold">$84,250</p>
                    <div class="mt-3 flex h-12 items-end gap-1.5" aria-hidden="true">
                        @foreach(['h-[35%]', 'h-[50%]', 'h-[42%]', 'h-[65%]', 'h-[55%]', 'h-[78%]', 'h-full'] as $i => $h)
                        <span class="flex-1 rounded-sm {{ $h }} {{ $i === 6 ? 'bg-brand' : 'bg-white/20' }}"></span>
                        @endforeach
                    </div>
                </div>

                {{-- Floating: hotel booking confirmation --}}
                <div class="absolute -right-3 top-24 hidden w-56 rounded-2xl border border-ink/10 bg-white p-4 shadow-lift sm:block lg:-right-8" data-depth="1.6">
                    <div class="flex items-center gap-2">
                        <span class="grid size-8 place-items-center rounded-full bg-brand text-ink"><i data-lucide="check" class="size-4"></i></span>
                        <div><p class="text-xs font-bold">Booking confirmed</p><p class="text-[0.65rem] text-ink/50">Hotel · #HB-20481</p></div>
                    </div>
                    <div class="mt-3 rounded-lg bg-cream p-2.5">
                        <p class="text-[0.7rem] font-semibold">Marina View Hotel</p>
                        <p class="mt-0.5 flex items-center gap-1 text-[0.62rem] text-ink/60"><i data-lucide="calendar" class="size-3"></i>12 – 16 Mar · 2 guests</p>
                    </div>
                </div>

                {{-- Floating: booking management --}}
                <div class="absolute -bottom-24 left-6 w-[min(300px,85%)] rounded-2xl border border-ink/10 bg-white p-4 shadow-lift sm:left-10" data-depth="1">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold">Today's bookings</p>
                        <span class="chip !py-0.5 !text-[0.6rem]"><span class="size-1.5 rounded-full bg-brand"></span>Live</span>
                    </div>
                    <div class="mt-3 grid gap-2 text-[0.68rem]">
                        @foreach([['plane', 'Flight · LHE–DXB', 'Ticketed'], ['hotel', 'Hotel · 4 nights', 'Confirmed'], ['file-check-2', 'Visa · UAE 30d', 'In review']] as $b)
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2"><i data-lucide="{{ $b[0] }}" class="size-3.5 text-ink/50"></i>{{ $b[1] }}</span>
                            <span class="rounded px-1.5 py-0.5 font-semibold {{ $b[2] === 'In review' ? 'bg-cream text-ink' : 'bg-ink text-white' }}">{{ $b[2] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Network accent --}}
                <div class="absolute right-0 -bottom-20 hidden items-center gap-2 rounded-full border border-ink/10 bg-white py-2 pr-4 pl-2 shadow-soft md:flex" data-depth="2">
                    <span class="relative grid size-8 place-items-center rounded-full bg-ink text-brand">
                        <span class="absolute inset-0 rounded-full bg-brand/40 animate-pulse-ring" aria-hidden="true"></span>
                        <i data-lucide="globe" class="relative size-4"></i>
                    </span>
                    <span class="text-[0.7rem] font-semibold">6 global suppliers connected</span>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
