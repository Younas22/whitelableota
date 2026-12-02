{{-- Inline conversion strip between sections.
     @include('pages.home.partials.cta-strip', ['title' => '…', 'text' => '…', 'location' => 'after-modules', 'bg' => 'bg-white']) --}}
@php $wa = wlo_whatsapp_url(); @endphp
<div class="{{ $bg ?? 'bg-white' }} pb-16 lg:pb-20">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col gap-5 rounded-3xl border border-ink/10 bg-white p-6 shadow-soft sm:p-7 lg:flex-row lg:items-center lg:justify-between" data-reveal>
            <div class="flex items-start gap-4">
                <span class="hidden size-12 shrink-0 place-items-center rounded-2xl bg-ink text-brand sm:grid"><i data-lucide="{{ $icon ?? 'sparkles' }}" class="size-5"></i></span>
                <div>
                    <p class="font-display text-xl font-bold text-ink">{{ $title }}</p>
                    <p class="mt-1 text-ink/65">{{ $text }}</p>
                </div>
            </div>
            <div class="flex shrink-0 flex-col gap-2.5 sm:flex-row">
                <a href="#consultation" class="btn btn-md btn-primary" data-track="cta" data-track-label="Get Your Platform Quote" data-track-location="{{ $location }}">
                    Get Your Platform Quote <i data-lucide="arrow-right" class="btn-arrow size-4"></i>
                </a>
                @if($wa)
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-md btn-secondary" data-track="whatsapp" data-track-location="{{ $location }}">
                    <i data-lucide="message-circle" class="size-4 text-brand"></i> WhatsApp
                </a>
                @else
                <a href="#consultation" class="btn btn-md btn-secondary" data-choose-package="Live Demo" data-track="demo" data-track-location="{{ $location }}">Request a demo</a>
                @endif
            </div>
        </div>
    </div>
</div>
