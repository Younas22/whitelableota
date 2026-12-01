{{-- SECTION 13 — Package comparison table --}}
@php $planNames = array_column($site['plans'], 'name'); @endphp
<section id="compare" class="scroll-mt-24 bg-white pb-20 lg:pb-28" aria-labelledby="compare-title">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col justify-between gap-4 border-t border-ink/10 pt-16 sm:flex-row sm:items-end" data-reveal>
            <h2 id="compare-title" class="font-display text-3xl font-bold tracking-tight sm:text-4xl">Compare packages</h2>
            <p class="text-sm text-ink/60 sm:hidden">Swipe the table to see all plans →</p>
        </div>

        <div class="mt-10 overflow-x-auto rounded-3xl border border-ink/10" data-reveal>
            <table class="w-full min-w-[720px] table-fixed border-collapse text-left text-sm">
                <caption class="sr-only">Feature comparison of WhiteLabelOTA packages</caption>
                <thead>
                    <tr class="bg-ink text-white">
                        <th scope="col" class="sticky left-0 z-10 w-[34%] bg-ink px-5 py-5 font-display text-base font-bold">Features</th>
                        @foreach($site['plans'] as $p)
                        <th scope="col" class="px-5 py-5 text-center {{ $p['popular'] ? 'bg-brand text-ink' : '' }}">
                            <span class="block font-display text-base font-extrabold">{{ $p['name'] }}</span>
                            <span class="mt-0.5 block text-xs font-semibold {{ $p['popular'] ? 'text-ink/70' : 'text-white/60' }}">${{ number_format($p['price']) }} one-time</span>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                @foreach($site['compare'] as $group => $rows)
                <tbody>
                    <tr class="bg-cream">
                        <th scope="rowgroup" colspan="{{ count($planNames) + 1 }}" class="sticky left-0 px-5 py-3 text-xs font-semibold tracking-[0.14em] text-ink/70 uppercase">{{ $group }}</th>
                    </tr>
                    @foreach($rows as $label => $values)
                    <tr class="border-t border-ink/10 transition-colors hover:bg-cream/50">
                        <th scope="row" class="sticky left-0 z-10 bg-white px-5 py-4 font-medium">{{ $label }}</th>
                        @foreach($values as $j => $v)
                        <td class="px-5 py-4 text-center {{ $site['plans'][$j]['popular'] ? 'bg-cream/40' : '' }}">
                            @if($v === true)
                                <span class="mx-auto grid size-6 place-items-center rounded-full bg-ink text-brand"><i data-lucide="check" class="size-3.5"></i></span><span class="sr-only">Included</span>
                            @elseif($v === false)
                                <span class="mx-auto block h-0.5 w-3 rounded-full bg-ink/25" aria-hidden="true"></span><span class="sr-only">Not included</span>
                            @else
                                <span class="text-[0.82rem] font-semibold">{{ $v }}</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
                @endforeach
            </table>
        </div>
    </div>
</section>
