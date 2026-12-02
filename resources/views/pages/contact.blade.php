@extends('common.layout')
@section('content')
@php
    // Contact details come from Admin → Website Settings (Contact / Social). Unset channels are hidden.
    $email    = \App\Models\Setting::getValue('contact_email', 'contact');
    $support  = \App\Models\Setting::getValue('support_email', 'contact');
    $phone    = \App\Models\Setting::getValue('contact_phone', 'contact');
    $whatsapp = \App\Models\Setting::getValue('whatsapp_number', 'social');
    $address  = \App\Models\Setting::getValue('business_address', 'contact');
    $waDigits = $whatsapp ? preg_replace('/\D+/', '', $whatsapp) : null;

    $channels = array_values(array_filter([
        $whatsapp ? ['icon' => 'message-circle', 'label' => 'WhatsApp', 'value' => $whatsapp, 'text' => 'Fastest way to reach our team.',
                     'href' => 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Hi! I would like to know more about ' . config('app.name') . '.'), 'cta' => 'Chat on WhatsApp', 'external' => true] : null,
        $email    ? ['icon' => 'mail', 'label' => 'Email', 'value' => $email, 'text' => 'Sales, pricing and partnerships.',
                     'href' => 'mailto:' . $email, 'cta' => 'Send an email', 'external' => false] : null,
        $support && $support !== $email ? ['icon' => 'headset', 'label' => 'Support', 'value' => $support, 'text' => 'Help for existing customers.',
                     'href' => 'mailto:' . $support, 'cta' => 'Email support', 'external' => false] : null,
        $phone    ? ['icon' => 'phone', 'label' => 'Phone', 'value' => $phone, 'text' => 'Talk to us directly.',
                     'href' => 'tel:' . preg_replace('/[^\d+]/', '', $phone), 'cta' => 'Call now', 'external' => false] : null,
    ]));

    $topics = ['Pricing & Packages', 'Live Demo Request', 'Supplier / API Integration', 'Customization', 'Technical Support', 'Partnership / Reseller', 'General Inquiry'];
    $site = config('whitelabel');
    $site['faqs'] = array_slice($site['faqs'], 0, 6);
@endphp

{{-- ===== Hero ===== --}}
<section class="relative overflow-hidden bg-white" aria-labelledby="contact-title">
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[38%] bg-cream lg:block" aria-hidden="true"></div>
    <svg class="pointer-events-none absolute top-10 right-[8%] hidden size-[360px] text-ink/10 lg:block" viewBox="0 0 400 400" fill="none" aria-hidden="true">
        <circle cx="200" cy="200" r="198" stroke="currentColor" stroke-dasharray="2 8"/>
        <circle cx="200" cy="200" r="130" stroke="currentColor" stroke-dasharray="2 8"/>
    </svg>

    <div class="relative mx-auto grid max-w-7xl gap-12 px-5 pt-14 pb-16 lg:grid-cols-12 lg:items-center lg:px-8 lg:pt-20 lg:pb-20">
        <div class="lg:col-span-7" data-stagger>
            <p class="eyebrow" data-reveal>Contact</p>
            <h1 id="contact-title" class="mt-6 font-display text-[2.4rem] leading-[1.05] font-extrabold tracking-[-0.03em] text-ink sm:text-5xl xl:text-6xl" data-reveal>
                Let's talk about your <span class="relative inline-block">travel platform.<svg class="absolute -bottom-2 left-0 h-3 w-full text-brand" viewBox="0 0 300 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9c60-6 180-8 296-3" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg></span>
            </h1>
            <p class="mt-7 max-w-xl text-base leading-relaxed text-ink/70 sm:text-lg" data-reveal>
                Questions about modules, pricing, supplier APIs or a live demo? Send us a message and an OTA expert will get back to you.
            </p>
            <div class="mt-9 flex flex-col gap-3 sm:flex-row" data-reveal>
                <a href="#contact-form" class="btn btn-lg btn-primary" data-magnetic>Send a message <i data-lucide="arrow-right" class="btn-arrow size-5"></i></a>
                <a href="{{ route('home') }}#consultation" class="btn btn-lg btn-secondary">Book a consultation</a>
            </div>
        </div>

        <div class="lg:col-span-5" data-reveal>
            <div class="relative mx-auto max-w-sm lg:mr-0 lg:ml-auto" data-parallax>
                <div class="rounded-3xl bg-ink p-6 text-white shadow-lift" data-depth="0.6">
                    <div class="flex items-center gap-3">
                        <span class="relative grid size-11 place-items-center rounded-full bg-brand text-ink">
                            <span class="absolute inset-0 rounded-full bg-brand/40 animate-pulse-ring" aria-hidden="true"></span>
                            <i data-lucide="message-circle" class="relative size-5"></i>
                        </span>
                        <div>
                            <p class="font-display font-bold">Our team is here to help</p>
                            <p class="text-xs text-white/60">Sales · Demos · Integrations · Support</p>
                        </div>
                    </div>
                    <ul class="mt-6 grid gap-3 text-sm">
                        @foreach([['clock', 'Reply within one business day'], ['package', 'Help choosing the right package'], ['headset', '24/7 support for customers']] as $p)
                        <li class="flex items-center gap-3 rounded-xl bg-white/[.06] px-3.5 py-3"><i data-lucide="{{ $p[0] }}" class="size-4 text-brand"></i>{{ $p[1] }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="absolute -bottom-6 -left-6 hidden rounded-2xl border border-ink/10 bg-white px-4 py-3 shadow-lift sm:block" data-depth="1.4">
                    <p class="flex items-center gap-2 text-xs font-bold"><span class="grid size-5 place-items-center rounded-full bg-brand"><i data-lucide="check" class="size-3"></i></span>Message received</p>
                    <p class="mt-0.5 text-[0.65rem] text-ink/55">An OTA expert will reply soon</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== Channels + form ===== --}}
<section id="contact-form" class="scroll-mt-24 border-t border-ink/10 bg-cream py-16 lg:py-24" aria-labelledby="form-title">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 lg:grid-cols-12 lg:px-8">

        {{-- Left: channels + next steps --}}
        <div class="grid content-start gap-5 lg:col-span-5" data-stagger>
            @foreach($channels as $c)
            <a href="{{ $c['href'] }}" @if($c['external']) target="_blank" rel="noopener" @endif @if($c['label'] === 'WhatsApp') data-track="whatsapp" data-track-location="contact" @endif
               class="group flex items-center gap-4 rounded-3xl border border-ink/10 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-ink hover:shadow-lift" data-reveal>
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-cream text-ink transition group-hover:bg-ink group-hover:text-brand"><i data-lucide="{{ $c['icon'] }}" class="size-5"></i></span>
                <span class="min-w-0 flex-1">
                    <span class="block text-xs font-semibold tracking-[0.12em] text-ink/50 uppercase">{{ $c['label'] }}</span>
                    <span class="mt-0.5 block truncate font-display text-lg font-bold">{{ $c['value'] }}</span>
                    <span class="block text-sm text-ink/60">{{ $c['text'] }}</span>
                </span>
                <i data-lucide="arrow-up-right" class="size-5 shrink-0 text-brand transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                <span class="sr-only">{{ $c['cta'] }}</span>
            </a>
            @endforeach

            @if($address)
            <div class="flex gap-4 rounded-3xl border border-ink/10 bg-white p-5" data-reveal>
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-cream text-ink"><i data-lucide="map-pin" class="size-5"></i></span>
                <span>
                    <span class="block text-xs font-semibold tracking-[0.12em] text-ink/50 uppercase">Office</span>
                    <span class="mt-1 block leading-relaxed whitespace-pre-line">{{ $address }}</span>
                </span>
            </div>
            @endif

            <div class="rounded-3xl bg-ink p-7 text-white" data-reveal>
                <h2 class="font-display text-xl font-bold">What happens next?</h2>
                <ol class="mt-5 grid gap-4">
                    @foreach(['We read your message and match it to the right specialist.', 'We reply within one business day with answers or a demo slot.', 'You get a clear recommendation — package, modules and timeline.'] as $i => $step)
                    <li class="flex gap-4 text-sm text-white/75">
                        <span class="grid size-7 shrink-0 place-items-center rounded-lg font-display text-xs font-extrabold {{ $i === 2 ? 'bg-brand text-ink' : 'bg-white/10 text-brand' }}">0{{ $i + 1 }}</span>
                        <span class="pt-1">{{ $step }}</span>
                    </li>
                    @endforeach
                </ol>
            </div>
        </div>

        {{-- Right: message form --}}
        <div class="lg:col-span-7" data-reveal>
            <form action="{{ route('contact.store') }}" method="POST" novalidate data-consult-form data-form-name="contact"
                  data-success="Thank you! Your message has been sent — we'll reply within one business day."
                  class="grid gap-5 rounded-[2rem] bg-white p-7 shadow-lift sm:grid-cols-2 sm:p-10">
                @csrf
                <div class="sm:col-span-2">
                    <h2 id="form-title" class="font-display text-3xl font-bold tracking-tight">Send us a message</h2>
                    <p class="mt-2 text-ink/65">Fields marked <span class="text-brand" aria-hidden="true">*</span><span class="sr-only">with an asterisk</span> are required.</p>
                </div>

                <div>
                    <label for="ct-name" class="field-label">Full Name <span class="text-brand" aria-hidden="true">*</span></label>
                    <input id="ct-name" name="name" type="text" autocomplete="name" required class="field" placeholder="e.g. Ayesha Khan" aria-describedby="ct-name-err">
                    <p id="ct-name-err" class="field-error" data-error-for="name" aria-live="polite"></p>
                </div>
                <div>
                    <label for="ct-email" class="field-label">Email <span class="text-brand" aria-hidden="true">*</span></label>
                    <input id="ct-email" name="email" type="email" autocomplete="email" required class="field" placeholder="you@yourcompany.com" aria-describedby="ct-email-err">
                    <p id="ct-email-err" class="field-error" data-error-for="email" aria-live="polite"></p>
                </div>
                <div>
                    <label for="ct-phone" class="field-label">Phone / WhatsApp</label>
                    <input id="ct-phone" name="phone" type="tel" autocomplete="tel" class="field" placeholder="Optional">
                </div>
                <div>
                    <label for="ct-service" class="field-label">Topic</label>
                    <div class="relative">
                        <select id="ct-service" name="service" class="field cursor-pointer appearance-none pr-10">
                            <option value="">Select a topic</option>
                            @foreach($topics as $t)<option @selected(request('topic') === $t)>{{ $t }}</option>@endforeach
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute top-1/2 right-3.5 size-4 -translate-y-1/2 text-ink/50"></i>
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label for="ct-subject" class="field-label">Subject <span class="text-brand" aria-hidden="true">*</span></label>
                    <input id="ct-subject" name="subject" type="text" required class="field" placeholder="How can we help?" aria-describedby="ct-subject-err">
                    <p id="ct-subject-err" class="field-error" data-error-for="subject" aria-live="polite"></p>
                </div>
                <div class="sm:col-span-2">
                    <label for="ct-message" class="field-label">Message <span class="text-brand" aria-hidden="true">*</span></label>
                    <textarea id="ct-message" name="message" rows="5" required maxlength="5000" class="field resize-y" placeholder="Tell us about your business and what you need…" aria-describedby="ct-message-err"></textarea>
                    <p id="ct-message-err" class="field-error" data-error-for="message" aria-live="polite"></p>
                </div>

                <div class="flex flex-col gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-ink/55">We'll only use your details to reply to this message.</p>
                    <button type="submit" class="btn btn-lg btn-primary w-full sm:w-auto" data-magnetic>
                        <span class="btn-label inline-flex items-center gap-2">Send Message <i data-lucide="send" class="size-4"></i></span>
                    </button>
                </div>
                <p data-form-status role="status" aria-live="polite"
                   class="hidden rounded-xl px-4 py-3 text-sm font-semibold sm:col-span-2 data-[state=success]:block data-[state=success]:bg-ink data-[state=success]:text-white data-[state=error]:block data-[state=error]:border data-[state=error]:border-brand data-[state=error]:bg-cream"></p>
            </form>
        </div>
    </div>
</section>

{{-- ===== FAQ (shared with homepage) ===== --}}
@include('pages.home.faq', ['site' => $site, 'faqCta' => false])

{{-- ===== CTA ===== --}}
<section class="bg-white py-20 lg:py-24" aria-labelledby="contact-cta-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] bg-ink px-7 py-12 text-white sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-10" data-reveal>
            <div class="pointer-events-none absolute -right-20 -bottom-36 hidden size-60 rounded-full bg-brand xl:block" aria-hidden="true"></div>
            <div class="relative max-w-2xl">
                <p class="eyebrow text-white/60">Pricing</p>
                <h2 id="contact-cta-title" class="mt-4 font-display text-3xl leading-tight font-extrabold tracking-tight sm:text-4xl">One-time purchase. Full source code.</h2>
                <p class="mt-3 text-white/65">Compare {{ implode(', ', array_column($site['plans'], 'name')) }} — every package is 20% off.</p>
            </div>
            <div class="relative mt-8 flex shrink-0 flex-col gap-3 sm:flex-row lg:mt-0 xl:mr-28">
                <a href="{{ route('home') }}#pricing" class="btn btn-lg btn-primary" data-magnetic>View pricing <i data-lucide="arrow-right" class="btn-arrow size-5"></i></a>
                <a href="{{ route('home') }}#compare" class="btn btn-lg btn-ghost-light">Compare packages</a>
            </div>
        </div>
    </div>
</section>
@endsection
