{{-- SECTION 06 — Four panels, one connected business (tabbed showcase) --}}
@php
    $panels = [
        ['id' => 'website',  'icon' => 'store',            'name' => 'Customer Website', 'text' => 'Your branded online booking storefront.',
         'points' => ['Branded online booking storefront', 'Flight and hotel search', 'Customer reservations']],
        ['id' => 'admin',    'icon' => 'layout-dashboard', 'name' => 'Admin Panel',      'text' => 'Run the entire business from one place.',
         'points' => ['Complete business management', 'Bookings and analytics', 'Supplier management', 'Users and settings']],
        ['id' => 'agent',    'icon' => 'briefcase',        'name' => 'Agent Panel',      'text' => 'A B2B workspace for your sub-agents.',
         'points' => ['Agent bookings', 'Markup management', 'B2B operations', 'Booking management']],
        ['id' => 'customer', 'icon' => 'user-round',       'name' => 'Customer Panel',   'text' => 'A personal account for every traveller.',
         'points' => ['Personal account', 'Booking history', 'Reservations and profile management']],
    ];
@endphp
@php $panelShot = fn (string $k) => ($p = config("whitelabel.screenshots.$k")) && is_file(public_path($p)) ? asset('public/' . $p) : null; @endphp
<section id="solutions" class="scroll-mt-24 bg-cream py-20 lg:py-28" aria-labelledby="panels-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="max-w-3xl" data-reveal>
            <p class="eyebrow">Four panels. One connected business.</p>
            <h2 id="panels-title" class="section-title mt-5">Every User Gets a Powerful Workspace.</h2>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-12 lg:gap-10" data-tabs>
            {{-- Tab list --}}
            <div class="no-scrollbar -mx-5 flex gap-2 overflow-x-auto px-5 lg:col-span-4 lg:mx-0 lg:flex-col lg:overflow-visible lg:px-0" role="tablist" aria-label="Platform panels" data-reveal>
                @foreach($panels as $i => $p)
                <button type="button" role="tab" id="tab-{{ $p['id'] }}" aria-controls="panel-{{ $p['id'] }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}" data-tab
                        class="group shrink-0 cursor-pointer rounded-2xl border border-transparent p-4 text-left transition hover:bg-white/70 aria-selected:border-ink/10 aria-selected:bg-white aria-selected:shadow-soft lg:p-5">
                    <span class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-white text-ink transition group-aria-selected:bg-ink group-aria-selected:text-brand"><i data-lucide="{{ $p['icon'] }}" class="size-5"></i></span>
                        <span class="font-display text-base font-bold whitespace-nowrap lg:text-lg">{{ $p['name'] }}</span>
                    </span>
                    <span class="mt-3 hidden text-sm text-ink/65 lg:block">{{ $p['text'] }}</span>
                    <ul class="mt-3 hidden gap-1.5 text-sm lg:group-aria-selected:grid">
                        @foreach($p['points'] as $pt)
                        <li class="flex items-center gap-2"><i data-lucide="check" class="size-4 text-brand"></i>{{ $pt }}</li>
                        @endforeach
                    </ul>
                </button>
                @endforeach
            </div>

            {{-- Panels --}}
            <div class="lg:col-span-8" data-reveal>
                {{-- Customer website --}}
                @if($shot = $panelShot('website'))
                <div role="tabpanel" id="panel-website" aria-labelledby="tab-website" data-tab-panel><img src="{{ $shot }}" alt="{{ config('app.name') }} Customer booking website" loading="lazy" decoding="async" width="1280" height="800" class="w-full rounded-3xl border border-ink/10 shadow-lift"></div>
                @else
                <div role="tabpanel" id="panel-website" aria-labelledby="tab-website" data-tab-panel class="overflow-hidden rounded-3xl border border-ink/10 bg-white shadow-lift">
                    <div class="flex items-center gap-2 border-b border-ink/10 px-4 py-3"><span class="size-2.5 rounded-full bg-ink/15"></span><span class="size-2.5 rounded-full bg-ink/15"></span><span class="size-2.5 rounded-full bg-ink/15"></span><span class="ml-3 rounded-md bg-cream px-3 py-1 text-[0.7rem] text-ink/60">yourbrand.travel/hotels</span></div>
                    <div class="grid gap-0 md:grid-cols-[1.1fr_1fr]">
                        <div class="bg-ink p-6 text-white sm:p-8">
                            <p class="text-xs font-semibold text-brand">Summer escapes</p>
                            <p class="mt-3 font-display text-3xl leading-tight font-extrabold">Stay somewhere you'll remember.</p>
                            <div class="mt-6 grid gap-2 rounded-xl bg-white p-3 text-ink">
                                <div class="rounded-lg bg-cream px-3 py-2 text-xs"><span class="text-ink/50">Destination</span><p class="font-semibold">Baku, Azerbaijan</p></div>
                                <div class="grid grid-cols-2 gap-2 text-xs"><div class="rounded-lg bg-cream px-3 py-2"><span class="text-ink/50">Check-in</span><p class="font-semibold">18 Jun</p></div><div class="rounded-lg bg-cream px-3 py-2"><span class="text-ink/50">Guests</span><p class="font-semibold">2 adults</p></div></div>
                                <span class="rounded-lg bg-brand py-2 text-center text-xs font-bold">Search hotels</span>
                            </div>
                        </div>
                        <div class="grid gap-3 p-5 sm:p-6">
                            @foreach([['Caspian Bay Resort', '$142'], ['Old City Suites', '$88'], ['Flame Towers View', '$119']] as $h)
                            <div class="flex items-center gap-3 rounded-xl border border-ink/10 p-3">
                                <span class="grid size-12 place-items-center rounded-lg bg-cream"><i data-lucide="hotel" class="size-5 text-ink/50"></i></span>
                                <div class="flex-1"><p class="text-sm font-bold">{{ $h[0] }}</p><p class="text-[0.7rem] text-ink/50">Free cancellation</p></div>
                                <p class="font-display font-extrabold">{{ $h[1] }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                @endif

                {{-- Admin panel --}}
                @if($shot = $panelShot('admin'))
                <div role="tabpanel" id="panel-admin" aria-labelledby="tab-admin" data-tab-panel hidden><img src="{{ $shot }}" alt="{{ config('app.name') }} Admin panel" loading="lazy" decoding="async" width="1280" height="800" class="w-full rounded-3xl border border-ink/10 shadow-lift"></div>
                @else
                <div role="tabpanel" id="panel-admin" aria-labelledby="tab-admin" data-tab-panel hidden class="overflow-hidden rounded-3xl border border-ink/10 bg-white shadow-lift">
                    <div class="grid md:grid-cols-[180px_1fr]">
                        <aside class="hidden bg-ink p-5 text-white md:block">
                            <p class="font-display text-sm font-extrabold">your<span class="text-brand">brand</span> admin</p>
                            <ul class="mt-6 grid gap-1 text-xs">
                                @foreach([['layout-dashboard', 'Dashboard', true], ['plane', 'Bookings', false], ['plug', 'Suppliers', false], ['users', 'Users', false], ['settings-2', 'Settings', false]] as $n)
                                <li class="flex items-center gap-2 rounded-lg px-2.5 py-2 {{ $n[2] ? 'bg-white/10 text-white' : 'text-white/55' }}"><i data-lucide="{{ $n[0] }}" class="size-3.5 {{ $n[2] ? 'text-brand' : '' }}"></i>{{ $n[1] }}</li>
                                @endforeach
                            </ul>
                        </aside>
                        <div class="p-5 sm:p-6">
                            <div class="grid grid-cols-3 gap-3">
                                @foreach([['Bookings', '1,284'], ['Revenue', '$212k'], ['Agents', '86']] as $k)
                                <div class="rounded-xl bg-cream p-3"><p class="text-[0.65rem] text-ink/55">{{ $k[0] }}</p><p class="mt-1 font-display text-lg font-extrabold sm:text-xl">{{ $k[1] }}</p></div>
                                @endforeach
                            </div>
                            <div class="mt-4 rounded-xl border border-ink/10 p-4">
                                <p class="text-xs font-bold">Bookings by product</p>
                                <div class="mt-3 grid gap-2.5 text-[0.7rem]">
                                    @foreach([['Flights', 'w-[78%]'], ['Hotels', 'w-[56%]'], ['Umrah', 'w-[34%]'], ['Visa', 'w-[22%]']] as $i => $b)
                                    <div class="grid grid-cols-[52px_1fr] items-center gap-3"><span>{{ $b[0] }}</span><span class="h-2 rounded-full bg-ink/10"><span class="block h-2 rounded-full {{ $b[1] }} {{ $i === 0 ? 'bg-brand' : 'bg-ink' }}"></span></span></div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mt-4 overflow-hidden rounded-xl border border-ink/10 text-[0.7rem]">
                                @foreach([['FL-88231', 'Ahmed R.', 'Ticketed'], ['HT-20481', 'Lena K.', 'Confirmed'], ['UM-1129', 'Group 14', 'Pending']] as $r)
                                <div class="grid grid-cols-3 border-b border-ink/10 px-3 py-2 last:border-0"><span class="font-semibold">{{ $r[0] }}</span><span>{{ $r[1] }}</span><span class="justify-self-end rounded px-1.5 {{ $r[2] === 'Pending' ? 'bg-cream' : 'bg-ink text-white' }}">{{ $r[2] }}</span></div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                @endif

                {{-- Agent panel --}}
                @if($shot = $panelShot('agent'))
                <div role="tabpanel" id="panel-agent" aria-labelledby="tab-agent" data-tab-panel hidden><img src="{{ $shot }}" alt="{{ config('app.name') }} Agent panel" loading="lazy" decoding="async" width="1280" height="800" class="w-full rounded-3xl border border-ink/10 shadow-lift"></div>
                @else
                <div role="tabpanel" id="panel-agent" aria-labelledby="tab-agent" data-tab-panel hidden class="rounded-3xl bg-ink p-5 text-white shadow-lift sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div><p class="text-xs text-white/55">Agent workspace</p><p class="font-display text-xl font-extrabold">Skyline Travels · B2B</p></div>
                        <div class="rounded-xl bg-white/10 px-4 py-2.5"><p class="text-[0.65rem] text-white/55">Credit balance</p><p class="font-display text-lg font-extrabold text-brand">$18,420.00</p></div>
                    </div>
                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div class="rounded-2xl bg-white p-5 text-ink">
                            <p class="text-xs font-bold">Markup rules</p>
                            @foreach([['Flights', '6%', 'w-[60%]'], ['Hotels', '12%', 'w-[80%]'], ['Tours', '8%', 'w-[45%]']] as $m)
                            <div class="mt-4">
                                <div class="flex justify-between text-xs"><span>{{ $m[0] }}</span><span class="font-bold">{{ $m[1] }}</span></div>
                                <div class="mt-2 h-1.5 rounded-full bg-ink/10"><div class="relative h-1.5 rounded-full bg-ink {{ $m[2] }}"><span class="absolute -top-1 -right-1.5 size-3.5 rounded-full border-2 border-white bg-brand"></span></div></div>
                            </div>
                            @endforeach
                        </div>
                        <div class="rounded-2xl border border-white/15 p-5">
                            <p class="text-xs font-bold">Recent agent bookings</p>
                            <ul class="mt-4 grid gap-3 text-xs">
                                @foreach([['plane', 'KHI → IST · 3 pax', '+$54'], ['hotel', 'Madinah · 5 nights', '+$120'], ['plane', 'LHE → LHR · 1 pax', '+$38']] as $a)
                                <li class="flex items-center justify-between"><span class="flex items-center gap-2"><i data-lucide="{{ $a[0] }}" class="size-3.5 text-brand"></i>{{ $a[1] }}</span><span class="font-semibold text-brand">{{ $a[2] }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                @endif

                {{-- Customer panel --}}
                @if($shot = $panelShot('customer'))
                <div role="tabpanel" id="panel-customer" aria-labelledby="tab-customer" data-tab-panel hidden><img src="{{ $shot }}" alt="{{ config('app.name') }} Customer panel" loading="lazy" decoding="async" width="1280" height="800" class="w-full rounded-3xl border border-ink/10 shadow-lift"></div>
                @else
                <div role="tabpanel" id="panel-customer" aria-labelledby="tab-customer" data-tab-panel hidden class="grid gap-5 rounded-3xl border border-ink/10 bg-white p-5 shadow-lift sm:p-8 md:grid-cols-[220px_1fr]">
                    <div class="rounded-2xl bg-cream p-5 text-center">
                        <span class="mx-auto grid size-16 place-items-center rounded-full bg-ink font-display text-xl font-extrabold text-white">SM</span>
                        <p class="mt-3 font-bold">Sara Malik</p>
                        <p class="text-xs text-ink/55">Member since 2023</p>
                        <div class="mt-4 grid grid-cols-2 gap-2 text-xs"><div class="rounded-lg bg-white p-2"><p class="font-extrabold">12</p><p class="text-ink/55">Trips</p></div><div class="rounded-lg bg-white p-2"><p class="font-extrabold">3</p><p class="text-ink/55">Upcoming</p></div></div>
                    </div>
                    <div>
                        <p class="text-sm font-bold">My bookings</p>
                        <div class="mt-3 grid gap-3">
                            @foreach([['plane', 'Dubai → Baku', '18 Jun · E-ticket ready', 'Upcoming'], ['hotel', 'Caspian Bay Resort', '18–22 Jun · Voucher', 'Upcoming'], ['plane', 'Lahore → Dubai', '02 Feb · Completed', 'Past']] as $b)
                            <div class="flex items-center gap-3 rounded-xl border border-ink/10 p-3">
                                <span class="grid size-10 place-items-center rounded-lg {{ $b[3] === 'Past' ? 'bg-cream text-ink/50' : 'bg-ink text-brand' }}"><i data-lucide="{{ $b[0] }}" class="size-4"></i></span>
                                <div class="flex-1"><p class="text-sm font-bold">{{ $b[1] }}</p><p class="text-[0.7rem] text-ink/55">{{ $b[2] }}</p></div>
                                <span class="rounded-md px-2 py-1 text-[0.65rem] font-semibold {{ $b[3] === 'Past' ? 'bg-cream' : 'bg-brand' }}">{{ $b[3] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                @endif

                {{-- Mobile: bullet points of the active tab --}}
                @foreach($panels as $i => $p)
                <ul class="mt-5 grid gap-2 text-sm lg:hidden" data-tab-points="panel-{{ $p['id'] }}" @if($i) hidden @endif>
                    @foreach($p['points'] as $pt)
                    <li class="flex items-center gap-2"><i data-lucide="check" class="size-4 text-brand"></i>{{ $pt }}</li>
                    @endforeach
                </ul>
                @endforeach
            </div>
        </div>
    </div>
</section>
