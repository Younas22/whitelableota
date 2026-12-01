{{-- SECTION 07 — Mobile experience --}}
<section id="mobile" class="scroll-mt-24 overflow-hidden bg-ink py-20 text-white lg:py-28" aria-labelledby="mobile-title">
    <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-5" data-stagger>
            <p class="eyebrow text-white/60" data-reveal>Mobile app</p>
            <h2 id="mobile-title" class="section-title mt-5 text-white" data-reveal>Your Travel Business. Everywhere.</h2>
            <p class="mt-5 max-w-md text-white/65 sm:text-lg" data-reveal>Your customers search, book and manage trips from their phone — in an app that carries your brand, not ours.</p>
            <ul class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-1" data-stagger>
                @foreach([['search', 'Flight search', 'Fast search with filters and fare details.'], ['hotel', 'Hotel booking', 'Rooms, rates and policies in a few taps.'], ['circle-check', 'Booking confirmation', 'E-tickets and vouchers delivered instantly.'], ['layout-dashboard', 'Customer dashboard', 'Trips, payments and profile in one place.']] as $f)
                <li class="flex gap-4" data-reveal>
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-white/15 text-brand"><i data-lucide="{{ $f[0] }}" class="size-5"></i></span>
                    <span><span class="block font-semibold">{{ $f[1] }}</span><span class="block text-sm text-white/55">{{ $f[2] }}</span></span>
                </li>
                @endforeach
            </ul>
        </div>

        {{-- Phones --}}
        <div class="lg:col-span-7" data-reveal>
            <div class="no-scrollbar -mx-5 flex snap-x gap-5 overflow-x-auto px-5 pb-4 sm:justify-center lg:mx-0 lg:items-end lg:overflow-visible lg:px-0" data-parallax>

                {{-- Phone 1: flight search --}}
                <div class="w-[230px] shrink-0 snap-center rounded-[2.2rem] border-[6px] border-white/15 bg-white p-3 text-ink lg:mb-12" data-depth="0.8">
                    <div class="mx-auto h-1.5 w-16 rounded-full bg-ink/15"></div>
                    <div class="mt-3 rounded-2xl bg-ink p-4 text-white">
                        <p class="text-[0.65rem] text-white/60">Good morning</p>
                        <p class="font-display text-base font-extrabold">Book a flight</p>
                    </div>
                    <div class="mt-3 grid gap-2 text-[0.68rem]">
                        <div class="rounded-xl bg-cream p-2.5"><span class="text-ink/50">From</span><p class="font-bold">Karachi · KHI</p></div>
                        <div class="rounded-xl bg-cream p-2.5"><span class="text-ink/50">To</span><p class="font-bold">Istanbul · IST</p></div>
                        <div class="grid grid-cols-2 gap-2"><div class="rounded-xl bg-cream p-2.5"><span class="text-ink/50">Date</span><p class="font-bold">22 May</p></div><div class="rounded-xl bg-cream p-2.5"><span class="text-ink/50">Travellers</span><p class="font-bold">2</p></div></div>
                        <span class="rounded-xl bg-brand py-2.5 text-center font-bold">Search flights</span>
                    </div>
                    <div class="mt-3 grid grid-cols-4 gap-1 border-t border-ink/10 pt-2.5 text-center text-[0.55rem] text-ink/50">
                        <span class="text-ink"><i data-lucide="plane" class="mx-auto size-4"></i>Flights</span><span><i data-lucide="hotel" class="mx-auto size-4"></i>Hotels</span><span><i data-lucide="calendar" class="mx-auto size-4"></i>Trips</span><span><i data-lucide="user-round" class="mx-auto size-4"></i>Profile</span>
                    </div>
                </div>

                {{-- Phone 2: hotel booking (front) --}}
                <div class="w-[250px] shrink-0 snap-center rounded-[2.4rem] border-[6px] border-brand bg-white p-3 text-ink shadow-lift" data-depth="1.6">
                    <div class="mx-auto h-1.5 w-16 rounded-full bg-ink/15"></div>
                    <div class="mt-3 grid h-32 place-items-center rounded-2xl bg-cream"><i data-lucide="building-2" class="size-10 text-ink/30"></i></div>
                    <p class="mt-3 font-display text-base font-extrabold">Bosphorus Garden Hotel</p>
                    <p class="flex items-center gap-1 text-[0.65rem] text-ink/55"><i data-lucide="map-pin" class="size-3"></i>Beşiktaş, Istanbul</p>
                    <div class="mt-3 grid gap-2 text-[0.68rem]">
                        @foreach([['Deluxe King', '$124', true], ['Twin Classic', '$98', false]] as $r)
                        <div class="flex items-center justify-between rounded-xl border p-2.5 {{ $r[2] ? 'border-ink' : 'border-ink/10' }}"><span class="font-semibold">{{ $r[0] }}</span><span class="font-extrabold">{{ $r[1] }}</span></div>
                        @endforeach
                    </div>
                    <span class="mt-3 block rounded-xl bg-ink py-2.5 text-center text-[0.7rem] font-bold text-white">Reserve · 3 nights</span>
                </div>

                {{-- Phone 3: confirmation + dashboard --}}
                <div class="w-[230px] shrink-0 snap-center rounded-[2.2rem] border-[6px] border-white/15 bg-white p-3 text-ink lg:mb-20" data-depth="1">
                    <div class="mx-auto h-1.5 w-16 rounded-full bg-ink/15"></div>
                    <div class="mt-4 text-center">
                        <span class="mx-auto grid size-12 place-items-center rounded-full bg-brand"><i data-lucide="check" class="size-6"></i></span>
                        <p class="mt-2 font-display text-base font-extrabold">You're all set!</p>
                        <p class="text-[0.65rem] text-ink/55">Booking #WL-77310 confirmed</p>
                    </div>
                    <div class="mt-4 rounded-2xl bg-ink p-3 text-white">
                        <div class="flex items-center justify-between text-[0.65rem]"><span class="font-bold">KHI</span><i data-lucide="plane" class="size-3.5 text-brand"></i><span class="font-bold">IST</span></div>
                        <div class="mt-2 border-t border-dashed border-white/20 pt-2 text-[0.6rem] text-white/60">22 May · 08:40 · Seat 14A</div>
                    </div>
                    <p class="mt-4 text-[0.68rem] font-bold">My trips</p>
                    <div class="mt-2 grid gap-1.5 text-[0.62rem]">
                        <div class="flex justify-between rounded-lg bg-cream px-2.5 py-2"><span>Istanbul · 3 nights</span><span class="font-semibold">May</span></div>
                        <div class="flex justify-between rounded-lg bg-cream px-2.5 py-2"><span>Umrah package</span><span class="font-semibold">Sep</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
