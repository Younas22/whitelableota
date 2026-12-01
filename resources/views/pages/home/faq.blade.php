{{-- SECTION 16 — FAQs (accordion; also emitted as FAQPage schema) --}}
<section id="faq" class="scroll-mt-24 bg-cream py-20 lg:py-28" aria-labelledby="faq-title">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-4" data-reveal>
            <div class="lg:sticky lg:top-28">
                <p class="eyebrow">FAQ</p>
                <h2 id="faq-title" class="section-title mt-5">Questions, answered.</h2>
                <p class="mt-5 text-ink/70">Can't find what you're looking for? Our team is happy to help.</p>
                @if($faqCta ?? true)<a href="{{ route('contact') }}" class="btn btn-md btn-dark mt-8">Contact us <i data-lucide="arrow-right" class="btn-arrow size-4 text-brand"></i></a>@endif
            </div>
        </div>

        <div class="lg:col-span-8" data-faq data-reveal>
            @foreach($site['faqs'] as $i => $f)
            <div class="border-b border-ink/15 first:border-t">
                <h3>
                    <button type="button" id="faq-q-{{ $i }}" aria-controls="faq-a-{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" data-faq-trigger
                            class="group flex w-full cursor-pointer items-center justify-between gap-6 py-6 text-left focus-visible:outline-none">
                        <span class="flex items-baseline gap-4">
                            <span class="font-display text-sm font-bold text-ink/40">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="font-display text-lg font-bold text-ink transition group-hover:text-ink/70 group-focus-visible:underline group-focus-visible:decoration-brand group-focus-visible:decoration-2 sm:text-xl">{{ $f['q'] }}</span>
                        </span>
                        <span class="faq-icon grid size-9 shrink-0 place-items-center rounded-full border border-ink/15 bg-white transition duration-300"><i data-lucide="plus" class="size-4"></i></span>
                    </button>
                </h3>
                <div id="faq-a-{{ $i }}" role="region" aria-labelledby="faq-q-{{ $i }}" class="faq-panel">
                    <div><p class="pr-14 pb-6 pl-10 leading-relaxed text-ink/70">{{ $f['a'] }}</p></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
