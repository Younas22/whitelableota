@extends('common.layout')
@section('content')
    {{-- Section 01 (announcement bar + navigation) lives in common/header.blade.php,
         Section 18 (footer) in common/footer.blade.php.
         Every section serves understanding, trust or lead capture; inline quote strips
         give a conversion point roughly every two screens. --}}
    @include('pages.home.hero')
    @include('pages.home.stats')
    @include('pages.home.suppliers')
    @include('pages.home.modules')
    @include('pages.home.partials.cta-strip', ['location' => 'after-modules', 'icon' => 'layers',
        'title' => 'Want these modules under your brand?', 'text' => 'Tell us which modules you need and get a clear one-time quote.'])
    @include('pages.home.panels')
    @include('pages.home.mobile')
    @include('pages.home.why')
    @include('pages.home.partials.cta-strip', ['location' => 'after-why', 'icon' => 'wallet',
        'title' => 'Own your platform — no monthly fees.', 'text' => 'One-time purchase with full source code. See what it costs for your business.'])
    @include('pages.home.ecosystem')
    @include('pages.home.how-it-works')
    @include('pages.home.stories')
    @include('pages.home.pricing')
    @include('pages.home.compare')
    @include('pages.home.consultation')
    @include('pages.home.blog')
    @include('pages.home.faq')
    @include('pages.home.final-cta')

    {{-- Mobile sticky quote bar (shown after the hero, hidden while the lead form is visible) --}}
    @php $stickyWa = wlo_whatsapp_url(); @endphp
    <div data-sticky-cta class="fixed inset-x-0 bottom-0 z-40 translate-y-full border-t border-ink/10 bg-white/95 p-3 backdrop-blur transition-transform duration-300 data-show:translate-y-0 lg:hidden"
         role="region" aria-label="Get a quote">
        <div class="mx-auto flex max-w-md gap-2">
            <a href="#consultation" class="btn btn-md btn-primary flex-1" data-track="cta" data-track-label="Get Your Platform Quote" data-track-location="sticky-mobile">
                Get Your Quote <i data-lucide="arrow-right" class="btn-arrow size-4"></i>
            </a>
            @if($stickyWa)
            <a href="{{ $stickyWa }}" target="_blank" rel="noopener" class="btn btn-md btn-dark" data-track="whatsapp" data-track-location="sticky-mobile" aria-label="Chat on WhatsApp">
                <i data-lucide="message-circle" class="size-5 text-brand"></i>
            </a>
            @else
            <a href="#consultation" class="btn btn-md btn-secondary" data-choose-package="Live Demo" data-track="demo" data-track-location="sticky-mobile">Demo</a>
            @endif
        </div>
    </div>
@endsection
