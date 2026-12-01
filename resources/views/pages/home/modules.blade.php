{{-- SECTION 05 — Complete travel booking ecosystem: five modules, asymmetric showcase --}}
<section id="platform" class="scroll-mt-24 bg-white py-20 lg:py-28" aria-labelledby="modules-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal>
            <div class="lg:col-span-7">
                <p class="eyebrow">The platform</p>
                <h2 id="modules-title" class="section-title mt-5">Everything Your Travel Business Needs.</h2>
            </div>
            <p class="text-ink/70 lg:col-span-5 lg:text-lg">
                Five booking modules on one platform — sell flights, hotels, tours, Umrah packages and visas from a single branded website.
            </p>
        </div>

        <div class="mt-14 grid gap-5 lg:grid-cols-12" data-stagger>

            {{-- 1 · Flights — large feature --}}
            <article class="group relative flex flex-col overflow-hidden rounded-3xl bg-ink p-7 text-white sm:p-9 lg:col-span-7 lg:row-span-2" data-reveal data-tilt>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="font-display text-sm font-bold text-brand">01</span>
                        <h3 class="mt-2 font-display text-3xl font-bold sm:text-4xl">Flight Booking Engine</h3>
                        <p class="mt-3 max-w-md text-white/65">Search, price, book and ticket flights from GDS and NDC suppliers with fare rules, baggage and PNR management.</p>
                    </div>
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand text-ink"><i data-lucide="plane" class="size-6"></i></span>
                </div>
                <div class="mt-9 flex flex-1 flex-col rounded-2xl bg-white p-4 text-ink transition duration-500 group-hover:-translate-y-1 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-ink/10 pb-3">
                        <p class="text-sm font-bold">LHE <span class="text-ink/40">→</span> JED · 3 Apr · 1 adult</p>
                        <div class="flex gap-1.5 text-[0.65rem] font-semibold"><span class="rounded-md bg-ink px-2 py-1 text-white">Cheapest</span><span class="rounded-md bg-cream px-2 py-1">Fastest</span><span class="hidden rounded-md bg-cream px-2 py-1 sm:inline">Non-stop</span></div>
                    </div>
                    <div class="mt-3 grid gap-2.5">
                        @foreach([['04:30', '07:55', '5h 25m', 'Non-stop', '$298', true], ['09:15', '14:40', '7h 25m', '1 stop · DXB', '$264', false], ['21:05', '00:30', '5h 25m', 'Non-stop', '$331', false]] as $f)
                        <div class="grid grid-cols-[1fr_auto] items-center gap-3 rounded-xl border p-3 sm:grid-cols-[auto_1fr_auto_auto] {{ $f[5] ? 'border-brand' : 'border-ink/10' }}">
                            <span class="hidden size-9 place-items-center rounded-lg bg-cream sm:grid"><i data-lucide="plane" class="size-4"></i></span>
                            <div>
                                <p class="text-sm font-bold">{{ $f[0] }} — {{ $f[1] }}</p>
                                <p class="text-[0.7rem] text-ink/55">{{ $f[2] }} · {{ $f[3] }}</p>
                            </div>
                            <span class="font-display text-lg font-extrabold">{{ $f[4] }}</span>
                            <span class="hidden rounded-lg px-3 py-1.5 text-xs font-semibold sm:inline {{ $f[5] ? 'bg-brand text-ink' : 'bg-ink text-white' }}">Select</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-auto grid gap-3 pt-5 sm:grid-cols-3">
                        <div class="rounded-xl bg-cream p-3"><p class="text-[0.65rem] text-ink/55">Fare rules</p><p class="text-xs font-bold">Refundable · fee $40</p></div>
                        <div class="rounded-xl bg-cream p-3"><p class="text-[0.65rem] text-ink/55">Baggage</p><p class="text-xs font-bold">30 kg + 7 kg cabin</p></div>
                        <div class="rounded-xl bg-ink p-3 text-white"><p class="text-[0.65rem] text-white/55">PNR</p><p class="flex items-center gap-1.5 text-xs font-bold">6YH2KQ <i data-lucide="circle-check" class="size-3.5 text-brand"></i></p></div>
                    </div>
                </div>
                <a href="#consultation" data-choose-package="Live Demo" class="mt-7 inline-flex items-center gap-2 self-start font-semibold text-white hover:text-brand">Explore module <i data-lucide="arrow-up-right" class="size-4 text-brand"></i></a>
            </article>

            {{-- 2 · Hotels --}}
            <article class="group flex flex-col rounded-3xl border border-ink/10 bg-cream p-7 transition hover:shadow-lift lg:col-span-5" data-reveal data-tilt>
                <div class="flex items-center justify-between">
                    <span class="font-display text-sm font-bold text-ink/50">02</span>
                    <span class="grid size-11 place-items-center rounded-xl bg-ink text-brand"><i data-lucide="hotel" class="size-5"></i></span>
                </div>
                <h3 class="mt-4 font-display text-2xl font-bold">Hotel Booking Engine</h3>
                <p class="mt-2 text-ink/70">Global hotel inventory with live rates, room types, cancellation policies and instant vouchers.</p>
                <div class="mt-6 flex gap-3 rounded-2xl bg-white p-3 shadow-soft transition duration-500 group-hover:-translate-y-1">
                    <div class="grid h-20 w-24 shrink-0 place-items-center rounded-xl bg-ink"><i data-lucide="building-2" class="size-8 text-white/40"></i></div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold">Old Town Boutique Hotel</p>
                        <p class="mt-0.5 flex items-center gap-1 text-[0.7rem] text-ink/55"><i data-lucide="map-pin" class="size-3"></i>Istanbul · 0.4 km to centre</p>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="flex gap-0.5 text-brand">@for($i = 0; $i < 4; $i++)<i data-lucide="star" class="size-3 fill-current"></i>@endfor</span>
                            <span class="text-sm font-extrabold">$96<span class="text-[0.65rem] font-medium text-ink/50"> /night</span></span>
                        </div>
                    </div>
                </div>
                <a href="#consultation" data-choose-package="Live Demo" class="mt-6 inline-flex items-center gap-2 self-start font-semibold hover:text-brand">Explore module <i data-lucide="arrow-up-right" class="size-4 text-brand"></i></a>
            </article>

            {{-- 3 · Tours --}}
            <article class="group flex flex-col rounded-3xl border border-ink/10 bg-white p-7 transition hover:border-ink hover:shadow-lift lg:col-span-5" data-reveal data-tilt>
                <div class="flex items-center justify-between">
                    <span class="font-display text-sm font-bold text-ink/50">03</span>
                    <span class="grid size-11 place-items-center rounded-xl bg-cream text-ink"><i data-lucide="map" class="size-5"></i></span>
                </div>
                <h3 class="mt-4 font-display text-2xl font-bold">Tour Management</h3>
                <p class="mt-2 text-ink/70">Create packages, departures and day-by-day itineraries, then sell them online with seats and pricing.</p>
                <ol class="mt-6 grid gap-2 text-sm">
                    @foreach(['Day 1 · Arrival & city walk', 'Day 2 · Cappadocia balloon', 'Day 3 · Departure'] as $i => $d)
                    <li class="flex items-center gap-3"><span class="grid size-6 place-items-center rounded-full text-[0.65rem] font-bold {{ $i === 1 ? 'bg-brand text-ink' : 'bg-ink text-white' }}">{{ $i + 1 }}</span>{{ $d }}</li>
                    @endforeach
                </ol>
                <a href="#consultation" data-choose-package="Live Demo" class="mt-6 inline-flex items-center gap-2 self-start font-semibold hover:text-brand">Explore module <i data-lucide="arrow-up-right" class="size-4 text-brand"></i></a>
            </article>

            {{-- 4 · Umrah --}}
            <article class="group flex flex-col justify-between rounded-3xl bg-ink p-7 text-white lg:col-span-4" data-reveal data-tilt>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="font-display text-sm font-bold text-brand">04</span>
                        <i data-lucide="moon-star" class="size-6 text-brand"></i>
                    </div>
                    <h3 class="mt-4 font-display text-2xl font-bold">Umrah Management</h3>
                    <p class="mt-2 text-white/65">Umrah packages with hotels in Makkah and Madinah, transport, groups and pilgrim documents.</p>
                </div>
                <div class="mt-6 grid grid-cols-3 gap-2 text-center text-[0.68rem]">
                    @foreach([['Makkah', '7 nights'], ['Madinah', '5 nights'], ['Group', '24 pax']] as $u)
                    <div class="rounded-xl border border-white/15 p-2.5"><p class="font-bold">{{ $u[0] }}</p><p class="text-white/55">{{ $u[1] }}</p></div>
                    @endforeach
                </div>
                <a href="#consultation" data-choose-package="Live Demo" class="mt-6 inline-flex items-center gap-2 self-start font-semibold hover:text-brand">Explore module <i data-lucide="arrow-up-right" class="size-4 text-brand"></i></a>
            </article>

            {{-- 5 · Visa --}}
            <article class="group grid gap-6 rounded-3xl border border-ink/10 bg-cream p-7 sm:grid-cols-2 sm:items-center lg:col-span-8" data-reveal data-tilt>
                <div>
                    <div class="flex items-center gap-3">
                        <span class="font-display text-sm font-bold text-ink/50">05</span>
                        <span class="grid size-11 place-items-center rounded-xl bg-ink text-brand"><i data-lucide="file-check-2" class="size-5"></i></span>
                    </div>
                    <h3 class="mt-4 font-display text-2xl font-bold">Visa Processing</h3>
                    <p class="mt-2 text-ink/70">Collect applications and documents online and keep customers updated at every step.</p>
                    <a href="#consultation" data-choose-package="Live Demo" class="mt-6 inline-flex items-center gap-2 font-semibold hover:text-brand">Explore module <i data-lucide="arrow-up-right" class="size-4 text-brand"></i></a>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-soft transition duration-500 group-hover:-translate-y-1">
                    <p class="text-xs font-bold">Application VA-1093 · UAE tourist visa</p>
                    <ol class="mt-4 grid gap-3">
                        @foreach([['Documents received', 'done'], ['Submitted to embassy', 'done'], ['Under review', 'now'], ['Visa issued', 'next']] as $s)
                        <li class="flex items-center gap-3 text-xs">
                            <span class="grid size-5 shrink-0 place-items-center rounded-full {{ $s[1] === 'done' ? 'bg-ink text-white' : ($s[1] === 'now' ? 'bg-brand text-ink' : 'border border-ink/20') }}">
                                @if($s[1] === 'done')<i data-lucide="check" class="size-3"></i>@endif
                            </span>
                            <span class="{{ $s[1] === 'next' ? 'text-ink/45' : 'font-semibold' }}">{{ $s[0] }}</span>
                        </li>
                        @endforeach
                    </ol>
                </div>
            </article>
        </div>
    </div>
</section>
