{{--
    Land Extent Converter – a pop-up (<dialog>) opened by the "Land Extent Converter" service tile
    (config/service-tiles.php: 'dialog' => 'land-converter').

    Sri Lankan survey plans (පිඹුරු) give land extent in Acres–Roods–Perches (A-R-P);
    Bimsaviya title certificates use hectares.
      1 acre = 4 roods = 160 perches
      1 perch = 25.29285264 m²   (a square rod: 16.5 ft × 16.5 ft)
      1 hectare = 10,000 m²
    Everything is calculated in the browser – nothing is sent to the server.
--}}
@php
    $inputClass = 'form-input min-h-touch w-full rounded-xl border-line bg-white text-lg font-semibold text-ink focus:border-primary focus:ring-primary aria-[invalid=true]:border-danger';
@endphp

<dialog id="land-converter" aria-labelledby="land-converter-title"
    class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-4xl overflow-hidden rounded-2xl bg-white p-0 text-ink shadow-lift backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
    <div class="flex max-h-[calc(100dvh-2rem)] flex-col">

        {{-- Header --}}
        <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-4 sm:px-8">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tile-plum text-white">
                    <x-icon name="calculator" class="h-6 w-6" />
                </span>
                <div>
                    <h2 id="land-converter-title" class="text-lg font-bold leading-tight sm:text-xl">{{ __('Land Extent Converter') }}</h2>
                    <p class="text-sm text-muted">{{ __('Survey plan extent (A-R-P) ⇄ hectares') }}</p>
                </div>
            </div>
            <button type="button" data-dialog-close
                class="inline-flex min-h-touch min-w-touch items-center justify-center rounded-xl text-ink hover:bg-primary-tint"
                aria-label="{{ __('Close') }}">
                <x-icon name="x" class="h-6 w-6" />
            </button>
        </div>

        {{-- Body (scrolls on small screens) --}}
        <div class="min-h-0 flex-1 overflow-y-auto px-5 py-6 sm:px-8" data-converter>
            <div class="grid gap-5 md:grid-cols-2">

                {{-- A-R-P → hectares --}}
                <form class="rounded-2xl bg-page p-5 sm:p-6" novalidate onsubmit="return false" aria-labelledby="arp-title">
                    <h3 id="arp-title" class="font-bold">{{ __('Plan extent to hectares') }}</h3>
                    <p class="mb-4 text-sm text-muted">{{ __('Enter the extent as written on the survey plan.') }}</p>

                    <div class="grid grid-cols-3 gap-3">
                        @foreach(['acres' => ['Acres', 'A'], 'roods' => ['Roods', 'R'], 'perches' => ['Perches', 'P']] as $field => [$label, $abbr])
                            <div>
                                <label for="arp-{{ $field }}" class="mb-1 block text-sm font-semibold">
                                    {{ __($label) }} <span class="text-muted">({{ $abbr }})</span>
                                </label>
                                <input id="arp-{{ $field }}" type="text" inputmode="decimal" autocomplete="off" placeholder="0"
                                    data-arp="{{ $field }}" aria-describedby="arp-error" class="{{ $inputClass }}">
                            </div>
                        @endforeach
                    </div>
                    <p id="arp-error" class="mt-2 min-h-[1.5rem] text-sm font-semibold text-danger" role="alert"></p>

                    <div class="rounded-xl bg-primary-tint p-4" aria-live="polite">
                        <p class="text-sm font-semibold text-primary-dark">{{ __('Extent in hectares') }}</p>
                        <p class="mt-1 text-3xl font-extrabold"><span data-out="ha">0</span> <span class="text-lg font-bold text-muted">ha</span></p>
                        <p class="mt-1 text-sm text-muted">
                            = <span data-out="m2" class="font-semibold text-ink">0</span> m²
                            · <span data-out="perches-total" class="font-semibold text-ink">0</span> {{ __('perches in total') }}
                        </p>
                    </div>
                </form>

                {{-- hectares → A-R-P --}}
                <form class="rounded-2xl bg-page p-5 sm:p-6" novalidate onsubmit="return false" aria-labelledby="ha-title">
                    <h3 id="ha-title" class="font-bold">{{ __('Hectares to plan extent') }}</h3>
                    <p class="mb-4 text-sm text-muted">{{ __('Enter the extent from a title certificate.') }}</p>

                    <label for="ha-input" class="mb-1 block text-sm font-semibold">{{ __('Hectares') }} <span class="text-muted">(ha)</span></label>
                    <input id="ha-input" type="text" inputmode="decimal" autocomplete="off" placeholder="0"
                        data-ha aria-describedby="ha-error" class="{{ $inputClass }}">
                    <p id="ha-error" class="mt-2 min-h-[1.5rem] text-sm font-semibold text-danger" role="alert"></p>

                    <div class="rounded-xl bg-primary-tint p-4" aria-live="polite">
                        <p class="text-sm font-semibold text-primary-dark">{{ __('Extent on a survey plan') }}</p>
                        <p class="mt-1 text-3xl font-extrabold">
                            <span data-out="a">0</span><span class="text-lg font-bold text-muted">A</span>
                            <span data-out="r">0</span><span class="text-lg font-bold text-muted">R</span>
                            <span data-out="p">0</span><span class="text-lg font-bold text-muted">P</span>
                        </p>
                        <p class="mt-1 text-sm text-muted">= <span data-out="ha-m2" class="font-semibold text-ink">0</span> m²</p>
                    </div>
                </form>
            </div>

            {{-- Quick reference --}}
            <ul class="mt-5 flex flex-wrap gap-2" aria-label="{{ __('Quick reference') }}">
                @foreach([
                    ['1 acre', '4 roods = 160 perches'],
                    ['1 rood', '40 perches'],
                    ['1 perch', '25.29 m²'],
                    ['1 hectare', '2.471 acres'],
                ] as [$unit, $value])
                    <li class="rounded-full border border-line px-3 py-1 text-sm">
                        <span class="font-bold">{{ __($unit) }}</span> <span class="text-muted">= {{ __($value) }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 text-sm text-muted">{{ __('Results are for guidance only. The extent on your survey plan or title certificate is the official figure.') }}</p>
        </div>
    </div>
</dialog>

@once
@push('scripts')
<script>
    (function () {
        const root = document.querySelector('[data-converter]');
        if (!root) return;

        const M2_PER_PERCH = 25.29285264;
        const PERCHES_PER_ROOD = 40;
        const PERCHES_PER_ACRE = 160;
        const MSG_INVALID = @json(__('Please enter numbers only (0 or more).'));

        const fmt = (n, digits) => n.toLocaleString('en-US', { maximumFractionDigits: digits });
        const out = (name) => root.querySelector(`[data-out="${name}"]`);

        // '' → 0; '1,250.5' → 1250.5; anything else (letters, negatives) → NaN
        const parse = (value) => {
            const v = value.replace(/,/g, '').trim();
            if (v === '') return 0;
            return /^\d*\.?\d+$|^\d+\.$/.test(v) ? parseFloat(v) : NaN;
        };

        const setError = (inputs, errorEl, bad) => {
            inputs.forEach((i) => i.setAttribute('aria-invalid', String(bad.includes(i))));
            errorEl.textContent = bad.length ? MSG_INVALID : '';
        };

        // A-R-P → hectares
        const arpInputs = [...root.querySelectorAll('[data-arp]')];
        const arpError = document.getElementById('arp-error');
        arpInputs.forEach((i) => i.addEventListener('input', () => {
            const values = arpInputs.map((el) => parse(el.value));
            const bad = arpInputs.filter((_, k) => Number.isNaN(values[k]));
            setError(arpInputs, arpError, bad);
            if (bad.length) return;

            const [a, r, p] = values;
            const perches = a * PERCHES_PER_ACRE + r * PERCHES_PER_ROOD + p;
            const m2 = perches * M2_PER_PERCH;
            out('ha').textContent = fmt(m2 / 10000, 4);
            out('m2').textContent = fmt(m2, 2);
            out('perches-total').textContent = fmt(perches, 2);
        }));

        // hectares → A-R-P
        const haInput = root.querySelector('[data-ha]');
        const haError = document.getElementById('ha-error');
        haInput.addEventListener('input', () => {
            const ha = parse(haInput.value);
            const bad = Number.isNaN(ha) ? [haInput] : [];
            setError([haInput], haError, bad);
            if (bad.length) return;

            const m2 = ha * 10000;
            let perches = Math.round((m2 / M2_PER_PERCH) * 100) / 100; // to 2 decimals
            const a = Math.floor(perches / PERCHES_PER_ACRE);
            perches -= a * PERCHES_PER_ACRE;
            const r = Math.floor(perches / PERCHES_PER_ROOD);
            perches -= r * PERCHES_PER_ROOD;

            out('a').textContent = fmt(a, 0);
            out('r').textContent = r;
            out('p').textContent = fmt(Math.round(perches * 100) / 100, 2);
            out('ha-m2').textContent = fmt(m2, 2);
        });
    })();
</script>
@endpush
@endonce
