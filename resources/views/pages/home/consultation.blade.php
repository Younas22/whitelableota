{{-- SECTION 14 — Consultation CTA + form (stored in Admin → Contact Messages) --}}
@php
    $businessTypes = ['Travel agency', 'Tour operator', 'Umrah & Hajj operator', 'B2B consolidator', 'Travel startup', 'Other'];
    $packages = array_merge(array_column($site['plans'], 'name'), ['Live Demo', 'Not sure yet']);
@endphp
<section id="consultation" class="scroll-mt-24 bg-cream py-20 lg:py-28" aria-labelledby="consult-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="grid overflow-hidden rounded-[2rem] bg-white shadow-lift lg:grid-cols-12">
            <div class="relative order-last overflow-hidden bg-ink p-8 text-white sm:p-12 lg:order-none lg:col-span-5" data-reveal>
                <svg class="pointer-events-none absolute -right-24 -bottom-24 size-80 text-white/10" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                    <circle cx="100" cy="100" r="99" stroke="currentColor" stroke-dasharray="2 6"/><circle cx="100" cy="100" r="60" stroke="currentColor" stroke-dasharray="2 6"/>
                </svg>
                <p class="eyebrow text-white/60">Consultation</p>
                <h2 id="consult-title" class="mt-5 font-display text-4xl leading-[1.08] font-bold tracking-tight sm:text-5xl">Let's Build Your Travel Business.</h2>
                <p class="mt-5 text-white/65 sm:text-lg">Tell us about your travel business and discover the right technology solution.</p>
                <ul class="relative mt-10 grid gap-4 text-sm">
                    @foreach(['A walkthrough of the platform and live demo', 'The right package for your modules and markets', 'Supplier and integration advice', 'A clear launch plan and timeline'] as $b)
                    <li class="flex items-start gap-3"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-brand text-ink"><i data-lucide="check" class="size-3"></i></span>{{ $b }}</li>
                    @endforeach
                </ul>
                @php $wa = wlo_whatsapp_url(); @endphp
                <div class="relative mt-10 grid gap-3 border-t border-white/10 pt-8">
                    <p class="text-sm font-semibold text-white/80">Prefer another way?</p>
                    <a href="#consultation" data-choose-package="Live Demo" data-track="demo" data-track-location="consultation"
                       class="flex items-center gap-3 rounded-2xl border border-white/15 px-4 py-3 text-sm font-semibold transition hover:border-brand">
                        <i data-lucide="layout-dashboard" class="size-5 text-brand"></i> Request a live demo instead
                    </a>
                    @if($wa)
                    <a href="{{ $wa }}" target="_blank" rel="noopener" data-track="whatsapp" data-track-location="consultation"
                       class="flex items-center gap-3 rounded-2xl bg-white px-4 py-3 text-sm font-semibold text-ink transition hover:bg-cream">
                        <i data-lucide="message-circle" class="size-5 text-brand"></i> Chat with us on WhatsApp
                    </a>
                    @endif
                </div>
            </div>

            <form action="{{ route('contact.store') }}" method="POST" novalidate data-consult-form data-form-name="consultation" class="grid gap-5 p-8 sm:grid-cols-2 sm:p-12 lg:col-span-7" data-reveal>
                @csrf
                <input type="hidden" name="form" value="consultation">
                <div class="sm:col-span-2 lg:hidden">
                    <p class="eyebrow">Free consultation</p>
                    <p class="mt-3 font-display text-2xl font-bold tracking-tight">Get your platform quote</p>
                    <p class="mt-1 text-sm text-ink/65">5 quick fields · reply within one business day</p>
                </div>

                <div class="sm:col-span-2">
                    <label for="c-name" class="field-label">Full Name</label>
                    <input id="c-name" name="name" type="text" autocomplete="name" required class="field" placeholder="e.g. Ayesha Khan" aria-describedby="c-name-err">
                    <p id="c-name-err" class="field-error" data-error-for="name" aria-live="polite"></p>
                </div>
                <div class="sm:col-span-2">
                    <label for="c-email" class="field-label">Business Email</label>
                    <input id="c-email" name="email" type="email" autocomplete="email" required class="field" placeholder="you@yourcompany.com" aria-describedby="c-email-err">
                    <p id="c-email-err" class="field-error" data-error-for="email" aria-live="polite"></p>
                </div>
                <div>
                    <label for="c-country" class="field-label">Country</label>
                    <input id="c-country" name="country" type="text" autocomplete="country-name" required class="field" placeholder="e.g. United Arab Emirates" aria-describedby="c-country-err">
                    <p id="c-country-err" class="field-error" data-error-for="country" aria-live="polite"></p>
                </div>
                <div>
                    <label for="c-type" class="field-label">Travel Business Type</label>
                    <div class="relative">
                        <select id="c-type" name="business_type" required class="field cursor-pointer appearance-none pr-10" aria-describedby="c-type-err">
                            <option value="">Select type</option>
                            @foreach($businessTypes as $t)<option>{{ $t }}</option>@endforeach
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute top-1/2 right-3.5 size-4 -translate-y-1/2 text-ink/50"></i>
                    </div>
                    <p id="c-type-err" class="field-error" data-error-for="business_type" aria-live="polite"></p>
                </div>
                <div class="sm:col-span-2">
                    <label for="c-pkg" class="field-label">Interested Package</label>
                    <div class="relative">
                        <select id="c-pkg" name="package" required class="field cursor-pointer appearance-none pr-10" aria-describedby="c-pkg-err">
                            <option value="">Select package</option>
                            @foreach($packages as $p)<option>{{ $p }}</option>@endforeach
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute top-1/2 right-3.5 size-4 -translate-y-1/2 text-ink/50"></i>
                    </div>
                    <p id="c-pkg-err" class="field-error" data-error-for="package" aria-live="polite"></p>
                </div>

                <div class="flex flex-col gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-ink/55">Takes 30 seconds. We reply within one business day — no spam.</p>
                    <button type="submit" class="btn btn-lg btn-primary w-full sm:w-auto" data-magnetic>
                        <span class="btn-label inline-flex items-center gap-2">Get Your Platform Quote <i data-lucide="send" class="size-4"></i></span>
                    </button>
                </div>
                <p data-form-status role="status" aria-live="polite"
                   class="hidden rounded-xl px-4 py-3 text-sm font-semibold sm:col-span-2 data-[state=success]:block data-[state=success]:bg-ink data-[state=success]:text-white data-[state=error]:block data-[state=error]:border data-[state=error]:border-brand data-[state=error]:bg-cream"></p>
            </form>
        </div>
    </div>
</section>
