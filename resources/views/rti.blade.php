@extends('layouts.app')

@section('title', __('Right to Information | Department of Land Title Settlement'))

@section('content')

    @include('partials.page-banner', [
        'title' => __('Right to Information'),
        'subtitle' => __('Requesting information under the Right to Information Act, No. 12 of 2016'),
    ])

    {{-- RTI officers (Admin → RTI Officers): filters, then the Head Office and Regional Offices tables --}}
    <section class="section bg-page">
        <div class="shell">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary">{{ __('Right to Information') }}</p>
            <h2 class="mt-1 text-2xl font-bold leading-tight text-ink sm:text-3xl">{{ __('RTI Officers Details') }}</h2>
            <p class="mt-2 max-w-3xl text-muted">{{ __('Find the Information Officer or Designated Officer for the office you need. Use the filters to narrow the list.') }}</p>

            {{-- Quick links: What is RTI? (pop-up below), Download Forms, FAQ --}}
            @php
                $rtiCards = [
                    ['title' => __('What is RTI?'), 'text' => __('Your right to information under Act No. 12 of 2016, and how to make a request.'),
                        'icon' => 'information-circle', 'color' => 'bg-tile-teal', 'dialog' => 'rti-about'],
                    ['title' => __('Download Forms'), 'text' => __('Request forms and other documents you may need.'),
                        'icon' => 'download', 'color' => 'bg-tile-amber', 'url' => route('downloads')],
                    ['title' => __('FAQ'), 'text' => __('Answers to common questions about our services.'),
                        'icon' => 'question-mark-circle', 'color' => 'bg-tile-plum', 'url' => route('faq')],
                ];
            @endphp
            <ul class="mt-6 grid gap-4 sm:grid-cols-3">
                @foreach($rtiCards as $card)
                    @php $tag = isset($card['dialog']) ? 'button' : 'a'; @endphp
                    <li class="fade-in">
                        <{{ $tag }}
                            @if(isset($card['dialog'])) type="button" data-dialog-open="{{ $card['dialog'] }}" aria-haspopup="dialog" aria-controls="{{ $card['dialog'] }}"
                            @else href="{{ $card['url'] }}" @endif
                            class="group flex h-full w-full items-start gap-4 rounded-2xl bg-white p-5 text-left shadow-soft ring-1 ring-line transition hover:-translate-y-0.5 hover:shadow-lift hover:ring-primary focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-accent motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full {{ $card['color'] }} text-white">
                                <x-icon :name="$card['icon']" class="h-6 w-6" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-lg font-bold leading-snug text-ink">{{ $card['title'] }}</span>
                                <span class="mt-1 block text-sm text-muted">{{ $card['text'] }}</span>
                            </span>
                            <x-icon name="arrow-right" class="mt-1 h-5 w-5 shrink-0 text-primary transition-transform group-hover:translate-x-1 motion-reduce:transition-none" />
                        </{{ $tag }}>
                    </li>
                @endforeach
            </ul>

            @if($headOfficers->isNotEmpty() || $regionalOfficers->isNotEmpty())
                {{-- Filters (work in the browser; without JavaScript every officer is simply shown) --}}
                <form class="mt-6 grid gap-3 rounded-2xl bg-white p-4 shadow-soft ring-1 ring-line sm:grid-cols-2 lg:grid-cols-5"
                    data-rti-filters role="search" aria-label="{{ __('Filter RTI officers') }}" onsubmit="return false">
                    <label class="block">
                        <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-muted">{{ __('Search') }}</span>
                        <input type="search" name="q" placeholder="{{ __('Name or designation') }}" autocomplete="off"
                            class="w-full rounded-lg border-line text-sm focus:border-primary focus:ring-primary">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-muted">{{ __('Office') }}</span>
                        <select name="office" class="w-full rounded-lg border-line text-sm focus:border-primary focus:ring-primary">
                            <option value="">{{ __('All offices') }}</option>
                            @if($headOfficers->isNotEmpty())
                                <option value="head_office">{{ __('Head Office') }}</option>
                            @endif
                            @if($offices->isNotEmpty())
                                <optgroup label="{{ __('Regional Offices') }}">
                                    @foreach($offices as $office)
                                        <option value="office-{{ $office->id }}">{{ $office->textIn('name') }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-muted">{{ __('Province') }}</span>
                        <select name="province" class="w-full rounded-lg border-line text-sm focus:border-primary focus:ring-primary">
                            <option value="">{{ __('All provinces') }}</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province }}">{{ __(\App\Models\RegionalOffice::PROVINCES[$province]) }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-muted">{{ __('District') }}</span>
                        <select name="district" class="w-full rounded-lg border-line text-sm focus:border-primary focus:ring-primary">
                            <option value="">{{ __('All districts') }}</option>
                            @foreach($districts as $district)
                                <option value="{{ $district }}" data-province="{{ \App\Models\RtiOfficer::DISTRICTS[$district] }}">{{ __($district) }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-muted">{{ __('RTI Officer Type') }}</span>
                        <select name="type" class="w-full rounded-lg border-line text-sm focus:border-primary focus:ring-primary">
                            <option value="">{{ __('All types') }}</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}">{{ __(\App\Models\RtiOfficer::TYPES[$type]) }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="flex justify-end sm:col-span-2 lg:col-span-5">
                        <button type="reset" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:underline">{{ __('Clear filters') }}</button>
                    </div>
                </form>
            @endif

            <div class="mt-8">
                @include('partials.rti-officers-table', ['id' => 'rti-head-office', 'heading' => __('Head Office'), 'officers' => $headOfficers])
                @include('partials.rti-officers-table', ['id' => 'rti-regional-offices', 'heading' => __('Regional Offices'), 'officers' => $regionalOfficers])
            </div>
        </div>
    </section>

    {{-- "What is RTI?" pop-up (opened by the first card; theme.js handles open/close) --}}
    <dialog id="rti-about" aria-labelledby="rti-about-title"
        class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-2xl overflow-hidden rounded-2xl bg-white p-0 text-ink shadow-lift backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
        <div class="flex max-h-[calc(100dvh-2rem)] flex-col">
            <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-4 sm:px-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tile-teal text-white">
                        <x-icon name="information-circle" class="h-6 w-6" />
                    </span>
                    <h2 id="rti-about-title" class="text-lg font-bold leading-tight sm:text-xl">{{ __('What is RTI?') }}</h2>
                </div>
                <button type="button" data-dialog-close class="flex h-10 w-10 items-center justify-center rounded-full text-muted hover:bg-page hover:text-ink" aria-label="{{ __('Close') }}">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>
            <div class="overflow-y-auto px-5 py-5 sm:px-8 sm:py-6">
                <p>{{ __('The Right to Information Act, No. 12 of 2016 gives every citizen of Sri Lanka the right to ask for information held by public authorities, including this Department.') }}</p>

                <h3 class="mt-5 font-bold">{{ __('How to request information') }}</h3>
                <ol class="mt-2 list-decimal space-y-2 pl-5">
                    <li>{{ __('Send your request in writing to the Information Officer of the relevant office (see the tables on this page), in Sinhala, Tamil or English.') }}</li>
                    <li>{{ __('The Information Officer gives you a receipt and must reply within 14 working days.') }}</li>
                    <li>{{ __('If your request is refused or not answered, you can appeal to the Designated Officer, and after that to the Right to Information Commission.') }}</li>
                </ol>
            </div>
        </div>
    </dialog>

    @push('scripts')
        <script>
            (function () {
                const form = document.querySelector('[data-rti-filters]');
                if (!form) return;
                const districtSelect = form.elements.district;

                function apply() {
                    const q = form.elements.q.value.trim().toLowerCase();
                    const office = form.elements.office.value;
                    const province = form.elements.province.value;
                    const district = districtSelect.value;
                    const type = form.elements.type.value;

                    // Only offer the districts of the chosen province
                    Array.from(districtSelect.options).forEach(function (opt) {
                        if (opt.value) opt.hidden = !!province && opt.dataset.province !== province;
                    });
                    if (districtSelect.selectedOptions[0] && districtSelect.selectedOptions[0].hidden) districtSelect.value = '';

                    document.querySelectorAll('[data-rti-section]').forEach(function (section) {
                        const rows = section.querySelectorAll('[data-rti-row]');
                        let shown = 0;
                        rows.forEach(function (row) {
                            const match = (!q || row.textContent.toLowerCase().includes(q))
                                && (!office || row.dataset.office === office)
                                && (!province || row.dataset.province === province)
                                && (!districtSelect.value || row.dataset.district === districtSelect.value)
                                && (!type || row.dataset.type === type);
                            row.hidden = !match;
                            if (match) shown++;
                        });
                        section.querySelector('[data-rti-count]').textContent = shown;
                        if (rows.length) {
                            section.querySelector('[data-rti-empty]').hidden = shown > 0;
                            section.querySelector('.overflow-x-auto').hidden = shown === 0;
                        }
                    });
                }

                form.addEventListener('input', apply);
                form.addEventListener('change', apply);
                form.addEventListener('reset', function () { setTimeout(apply); });
            })();
        </script>
    @endpush

@endsection
