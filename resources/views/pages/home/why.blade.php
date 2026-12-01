{{-- SECTION 08 — Why choose WhiteLabelOTA: asymmetric bento grid --}}
<section class="bg-white py-20 lg:py-28" aria-labelledby="why-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="max-w-3xl" data-reveal>
            <p class="eyebrow">Why WhiteLabelOTA</p>
            <h2 id="why-title" class="section-title mt-5">Everything You Need. Nothing You Don't.</h2>
        </div>

        <div class="mt-14 grid auto-rows-[minmax(0,auto)] gap-4 sm:grid-cols-2 lg:grid-cols-4" data-stagger>

            {{-- One-time purchase + no subscriptions (large) --}}
            <article class="group flex flex-col justify-between rounded-3xl bg-ink p-7 text-white sm:col-span-2 lg:row-span-2" data-reveal data-tilt>
                <div>
                    <span class="chip !border-white/15 !bg-white/10 !text-white"><span class="size-1.5 rounded-full bg-brand"></span>Pricing model</span>
                    <h3 class="mt-5 font-display text-3xl font-bold sm:text-4xl">One-Time Purchase.<br><span class="text-brand">No Monthly Subscriptions.</span></h3>
                    <p class="mt-4 max-w-md text-white/65">Pay once and own your platform — no recurring platform subscription to budget for.</p>
                </div>
                <div class="mt-10 grid grid-cols-[1fr_auto] items-end gap-4 rounded-2xl bg-white p-5 text-ink transition duration-500 group-hover:-translate-y-1">
                    <div>
                        <p class="text-xs text-ink/55">Your platform cost</p>
                        <p class="font-display text-3xl font-extrabold">One-time <span class="text-base font-bold text-ink/50">USD</span></p>
                        <p class="mt-1 text-xs text-ink/55">Monthly subscription: <span class="font-bold text-ink">$0</span></p>
                    </div>
                    <span class="grid size-14 place-items-center rounded-2xl bg-brand"><i data-lucide="wallet" class="size-7"></i></span>
                </div>
            </article>

            {{-- Complete source code --}}
            <article class="flex flex-col rounded-3xl border border-ink/10 bg-cream p-6 sm:col-span-2" data-reveal data-tilt>
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-xl font-bold">Complete Source Code</h3>
                    <i data-lucide="code-2" class="size-6 text-brand"></i>
                </div>
                <pre class="mt-4 overflow-hidden rounded-2xl bg-ink p-4 font-mono text-[0.72rem] leading-relaxed text-white/80"><span class="text-brand">$</span> git clone yourbrand-ota.git
<span class="text-white/45">✓ flights/  hotels/  tours/  umrah/  visa/</span>
<span class="text-white/45">✓ admin/  agent/  customer/  mobile/</span>
<span class="text-brand">→</span> 100% yours to host and extend</pre>
            </article>

            {{-- White-label branding --}}
            <article class="rounded-3xl border border-ink/10 bg-white p-6 transition hover:border-ink hover:shadow-lift" data-reveal data-tilt>
                <i data-lucide="palette" class="size-6 text-brand"></i>
                <h3 class="mt-4 font-display text-lg font-bold">100% White-Label Branding</h3>
                <div class="mt-4 flex gap-2" aria-hidden="true"><span class="size-8 rounded-lg bg-ink"></span><span class="size-8 rounded-lg bg-brand"></span><span class="size-8 rounded-lg border border-ink/10 bg-cream"></span><span class="grid size-8 place-items-center rounded-lg border border-dashed border-ink/30 text-[0.6rem] font-bold">LOGO</span></div>
            </article>

            {{-- Arabic RTL --}}
            <article class="rounded-3xl border border-ink/10 bg-white p-6 transition hover:border-ink hover:shadow-lift" data-reveal data-tilt>
                <i data-lucide="languages" class="size-6 text-brand"></i>
                <h3 class="mt-4 font-display text-lg font-bold">Arabic RTL</h3>
                <p dir="rtl" lang="ar" class="mt-3 rounded-xl bg-cream px-3 py-2 text-right text-sm font-semibold">احجز رحلتك القادمة</p>
            </article>

            {{-- Small feature tiles --}}
            @foreach([
                ['users', 'B2B and B2C Ready', 'Sell to travellers and sub-agents.'],
                ['coins', 'Multi-Currency', 'Show prices in your markets\' currencies.'],
                ['globe', 'Multi-Language', 'Translate the whole storefront.'],
                ['smartphone', 'Mobile Responsive', 'Every page works on every screen.'],
                ['wrench', 'Customization', 'Extend features to fit your workflow.'],
                ['headset', 'Technical Support', 'Real people who know the platform.'],
            ] as $f)
            <article class="group rounded-3xl border border-ink/10 bg-white p-6 transition hover:-translate-y-1 hover:border-ink hover:shadow-lift" data-reveal>
                <span class="grid size-10 place-items-center rounded-xl bg-cream text-ink transition group-hover:bg-ink group-hover:text-brand"><i data-lucide="{{ $f[0] }}" class="size-5"></i></span>
                <h3 class="mt-4 font-display text-lg font-bold">{{ $f[1] }}</h3>
                <p class="mt-1 text-sm text-ink/60">{{ $f[2] }}</p>
            </article>
            @endforeach

            {{-- Supplier integrations (wide) --}}
            <article class="flex flex-col justify-between gap-5 rounded-3xl bg-brand p-6 sm:col-span-2 sm:flex-row sm:items-center" data-reveal data-tilt>
                <div>
                    <h3 class="font-display text-xl font-bold">Supplier Integrations</h3>
                    <p class="mt-1 text-sm text-ink/75">Flights, hotels and payments connected out of the box.</p>
                </div>
                <a href="#ecosystem" class="btn btn-md btn-dark shrink-0">See integrations <i data-lucide="arrow-right" class="btn-arrow size-4 text-brand"></i></a>
            </article>
        </div>
    </div>
</section>
