{{-- SECTION 12 — Pricing (USD, one-time, 20% off) --}}
<section id="pricing" class="scroll-mt-24 bg-white py-20 lg:py-28" aria-labelledby="pricing-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="mx-auto max-w-3xl text-center" data-reveal>
            <p class="eyebrow justify-center">Pricing</p>
            <h2 id="pricing-title" class="section-title mt-5">One Price. Yours Forever.</h2>
            <p class="section-lead mx-auto">Every package is a one-time purchase in USD — no subscriptions. Save 20% on all plans.</p>
        </div>

        <div class="mt-16 grid items-stretch gap-5 lg:grid-cols-3 lg:gap-0" data-stagger>
            @foreach($site['plans'] as $i => $plan)
            @php $pop = $plan['popular']; $save = (int) round(100 - $plan['price'] / $plan['was'] * 100); @endphp
            <article class="relative flex flex-col rounded-3xl p-7 sm:p-8 {{ $pop ? 'z-10 bg-ink text-white shadow-lift lg:-my-6 lg:py-12' : 'border border-ink/10 bg-white' }} {{ !$pop && $i === 0 ? 'lg:rounded-r-none lg:border-r-0' : '' }} {{ !$pop && $i === 2 ? 'lg:rounded-l-none lg:border-l-0' : '' }}"
                     aria-labelledby="plan-{{ $i }}" data-reveal>
                @if($pop)
                <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-brand px-4 py-1.5 text-xs font-bold tracking-wide whitespace-nowrap text-ink uppercase">Most popular</span>
                @endif
                <div class="flex items-center justify-between gap-3">
                    <h3 id="plan-{{ $i }}" class="font-display text-2xl font-extrabold">{{ $plan['name'] }}</h3>
                    <span class="rounded-lg px-2.5 py-1 text-xs font-bold {{ $pop ? 'bg-brand text-ink' : 'bg-cream text-ink' }}">Save {{ $save }}%</span>
                </div>
                <p class="mt-2 min-h-12 text-sm {{ $pop ? 'text-white/65' : 'text-ink/65' }}">{{ $plan['tagline'] }}</p>

                <div class="mt-6 border-y py-6 {{ $pop ? 'border-white/10' : 'border-ink/10' }}">
                    <p class="text-sm {{ $pop ? 'text-white/50' : 'text-ink/50' }}"><span class="sr-only">Original price </span><s>${{ number_format($plan['was']) }}</s></p>
                    <p class="mt-1 flex items-end gap-2">
                        <span class="sr-only">Now </span>
                        <span class="font-display text-5xl font-extrabold tracking-tight">${{ number_format($plan['price']) }}</span>
                        <span class="mb-1.5 text-sm font-semibold {{ $pop ? 'text-white/60' : 'text-ink/60' }}">USD · one-time</span>
                    </p>
                </div>

                <ul class="mt-6 grid flex-1 gap-3 text-sm">
                    @foreach($plan['features'] as $f)
                    @php $inherit = str_starts_with($f, 'Everything in'); @endphp
                    <li class="flex items-start gap-3 {{ $inherit ? 'font-semibold' : '' }}">
                        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full {{ $pop ? 'bg-brand text-ink' : ($inherit ? 'bg-ink text-brand' : 'bg-cream text-ink') }}"><i data-lucide="{{ $inherit ? 'plus' : 'check' }}" class="size-3"></i></span>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>

                <a href="#consultation" data-choose-package="{{ $plan['name'] }}"
                   class="btn btn-lg mt-8 w-full {{ $pop ? 'btn-primary' : 'btn-secondary' }}" @if($pop) data-magnetic @endif>
                    Choose {{ $plan['name'] }} <i data-lucide="arrow-right" class="btn-arrow size-5"></i>
                </a>
            </article>
            @endforeach
        </div>

        <p class="mt-12 text-center text-sm text-ink/60" data-reveal>
            Not sure which package fits? <a href="#compare" class="font-semibold text-ink underline decoration-brand decoration-2 underline-offset-4 hover:text-brand">Compare packages</a>
            or <a href="#consultation" class="font-semibold text-ink underline decoration-brand decoration-2 underline-offset-4 hover:text-brand">talk to an OTA expert</a>.
        </p>
    </div>
</section>
