@php
    $fHome = route('home');
    $social = collect([
        'LinkedIn'  => [\App\Models\Setting::getValue('linkedin_url', 'social'),  'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.75h4v11H3v-11Zm6.5 0h3.8v1.5h.06c.53-1 1.83-2.06 3.77-2.06 4.03 0 4.77 2.65 4.77 6.1v5.46h-4v-4.84c0-1.16-.02-2.64-1.6-2.64-1.62 0-1.86 1.26-1.86 2.56v4.92h-4v-11Z'],
        'Facebook'  => [\App\Models\Setting::getValue('facebook_url', 'social'),  'M14 8.5V6.6c0-.85.2-1.3 1.53-1.3H17.5V2h-2.86C11.24 2 10 3.68 10 6.5v2H7.5v3.3H10V22h4V11.8h2.92l.39-3.3H14Z'],
        'X'         => [\App\Models\Setting::getValue('twitter_url', 'social'),   'M17.53 3H20.6l-6.7 7.66L21.8 21h-6.18l-4.84-6.33L5.24 21H2.17l7.17-8.2L1.76 3h6.33l4.38 5.79L17.53 3Zm-1.08 16.18h1.7L7.18 4.73H5.36l11.09 14.45Z'],
        'Instagram' => [\App\Models\Setting::getValue('instagram_url', 'social'), 'M12 7.3a4.7 4.7 0 1 0 0 9.4 4.7 4.7 0 0 0 0-9.4Zm0 7.75a3.05 3.05 0 1 1 0-6.1 3.05 3.05 0 0 1 0 6.1Zm6-7.94a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0ZM21.9 8.2c-.06-1.5-.4-2.83-1.5-3.92C19.3 3.2 17.98 2.85 16.47 2.78 14.92 2.7 9.08 2.7 7.53 2.78 6.03 2.85 4.7 3.2 3.6 4.28 2.5 5.37 2.17 6.7 2.1 8.2c-.09 1.56-.09 6.04 0 7.6.06 1.5.4 2.83 1.5 3.92 1.1 1.09 2.42 1.43 3.93 1.5 1.55.09 6.2.09 7.75 0 1.5-.07 2.83-.41 3.92-1.5 1.1-1.09 1.44-2.42 1.5-3.92.09-1.56.09-6.03 0-7.6Z'],
        'YouTube'   => [\App\Models\Setting::getValue('youtube_url', 'social'),   'M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8ZM9.75 15.02V8.98L15.5 12l-5.75 3.02Z'],
    ])->filter(fn ($v) => !empty($v[0]));
    $contactEmail = \App\Models\Setting::getValue('contact_email', 'contact');

    $cols = [
        'Platform' => [
            ['Flight Booking Engine', $fHome . '#platform'], ['Hotel Booking Engine', $fHome . '#platform'],
            ['Tours & Umrah', $fHome . '#platform'], ['Visa Processing', $fHome . '#platform'], ['Mobile App', $fHome . '#mobile'],
        ],
        'Solutions' => [
            ['Customer Website', $fHome . '#solutions'], ['Admin Panel', $fHome . '#solutions'],
            ['Agent Panel (B2B)', $fHome . '#solutions'], ['Customer Panel', $fHome . '#solutions'], ['Integrations', $fHome . '#integrations'],
        ],
        'Resources' => [
            ['Pricing', $fHome . '#pricing'], ['Compare Packages', $fHome . '#compare'], ['Blog', route('blog')],
            ['How It Works', $fHome . '#how-it-works'], ['FAQ', $fHome . '#faq'],
        ],
        'Company' => [
            ['About Us', $fHome . '#about'], ['Contact', route('contact')], ['Book a Consultation', $fHome . '#consultation'],
        ],
    ];
@endphp
<footer class="bg-ink text-white" aria-label="Site footer">
    <div class="mx-auto max-w-7xl px-5 pt-16 pb-10 lg:px-8 lg:pt-20">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ $fHome }}" aria-label="{{ config('app.name') }} home" class="inline-block"><img src="{{ \App\Services\BrandLogo::url('white') }}" alt="{{ config('app.name') }}" class="h-24 w-auto max-w-[320px] object-contain mix-blend-lighten" loading="lazy" decoding="async"></a>
                <p class="mt-5 max-w-sm text-[0.95rem] leading-relaxed text-white/60">
                    White-label travel booking technology for travel agencies, tour operators and travel entrepreneurs.
                    Your brand, your business, your platform — with full source code ownership.
                </p>
                @if($contactEmail)
                <a href="mailto:{{ $contactEmail }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-brand">
                    <i data-lucide="mail" class="size-4 text-brand"></i>{{ $contactEmail }}
                </a>
                @endif
                @if($social->isNotEmpty())
                <div class="mt-6 flex gap-2.5">
                    @foreach($social as $name => [$url, $path])
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $name }}"
                       class="grid size-10 place-items-center rounded-xl border border-white/15 text-white/70 transition hover:-translate-y-0.5 hover:border-brand hover:text-brand">
                        <svg viewBox="0 0 24 24" class="size-4 fill-current" aria-hidden="true"><path d="{{ $path }}"/></svg>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-10 sm:grid-cols-4 lg:col-span-8">
                @foreach($cols as $title => $links)
                <div>
                    <h2 class="font-display text-sm font-bold tracking-wide text-white">{{ $title }}</h2>
                    <ul class="mt-4 space-y-3">
                        @foreach($links as [$label, $href])
                        <li><a href="{{ $href }}" class="text-sm text-white/60 transition hover:text-brand">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mt-16 flex flex-col gap-4 border-t border-white/10 pt-8 text-sm text-white/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-brand" aria-hidden="true"></span> One-time purchase · Full source code · White-label</p>
        </div>
    </div>
</footer>

</body>
</html>
