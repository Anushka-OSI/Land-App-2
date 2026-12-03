@extends('layouts.app')

@section('title', __('Home | Department of Land Title Settlement | Sri Lanka'))

@section('content')
@php
    // Service tiles: config/service-tiles.php (a tile whose route does not exist is skipped)
    $tiles = collect(config('service-tiles', []))
        ->filter(fn ($t) => isset($t['url']) || isset($t['dialog']) || (isset($t['route']) && Route::has($t['route'])));


    $ho = \App\Support\HeadOfficeDetails::class;
    $contact = array_filter([
        'phone' => $ho::contact('phone'),
        'email' => $ho::contact('email'),
        'address' => preg_replace('/\s*,?\s*\R\s*/u', ', ', (string) $ho::text('address')),
        'hours' => $ho::text('hours'),
    ]);
@endphp

    {{-- 1. Hero --}}
    <x-hero :announcements="$announcements" />

    {{-- 2. Left: Our Ministers (flush to the left edge of the page).
         Right: Popular Services and the Media Centre (latest News and Events). The RTI banner follows, full width. --}}
    <section class="bg-page lg:flex lg:items-start">

        {{-- Our Ministers – Admin → Ministers (first 4 by display order). 2×2 grid on phones, a column from lg. --}}
        @if($ministers->isNotEmpty())
            <aside class="bg-white px-4 py-8 shadow-soft sm:px-6 lg:w-72 lg:shrink-0 lg:rounded-br-3xl lg:px-2 lg:py-10 xl:w-80"
                aria-labelledby="ministers-title">
                <div class="text-center">
                    <p class="text-sm font-semibold uppercase tracking-wider text-primary">{{ __('Leadership') }}</p>
                    <h2 id="ministers-title" class="mb-5 mt-1 text-2xl font-bold leading-tight text-ink">{{ __('Our Ministers') }}</h2>
                </div>

                <ul class="ministers-list grid grid-cols-1 gap-3 sm:grid-cols-4 lg:grid-cols-1 lg:gap-0 lg:divide-y lg:divide-line">
                    @foreach($ministers as $minister)
                    <li class="fade-in lg:py-1 minister-item">
                        <x-minister-card :minister="$minister" :featured="true" />
                    </li>
                    @endforeach
                </ul>
            </aside>
        @endif

        <div class="min-w-0 flex-1 px-4 py-10 sm:px-6 lg:px-10 lg:py-12 xl:px-12">
            <div class="mx-auto max-w-6xl">
                {{-- Popular Services – compact tiles from config/service-tiles.php --}}
                <section id="services" class="scroll-mt-24" aria-labelledby="services-title">
                    <p class="text-sm font-semibold uppercase tracking-wider text-primary">{{ __('What We Offer') }}</p>
                    <h2 id="services-title" class="mb-5 mt-1 text-2xl font-bold leading-tight text-ink">{{ __('Popular Services') }}</h2>

                    <ul class="grid gap-3 sm:grid-cols-2 sm:gap-4 xl:grid-cols-3">
                        @foreach($tiles as $tile)
                            <li class="fade-in"><x-service-tile :tile="$tile" /></li>
                        @endforeach
                    </ul>
                </section>

                {{-- Media Centre: latest News and Events side by side (stacked below xl, where the column is narrow) --}}
                <section class="mt-12 lg:mt-14" aria-labelledby="media-title">
                    {{-- Same heading size as Popular Services above --}}
                    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wider text-primary">{{ __('Stay Informed') }}</p>
                            <h2 id="media-title" class="mt-1 text-2xl font-bold leading-tight text-ink">{{ __('Media Centre') }}</h2>
                        </div>
                        <a href="{{ route('news') }}"
                            class="inline-flex min-h-touch items-center gap-1 text-sm font-semibold text-primary hover:text-primary-dark">
                            {{ __('View all') }}<x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>

                    <div class="grid gap-6 xl:grid-cols-2">
                        @foreach([
                            ['id' => 'home-news', 'title' => 'Latest News', 'icon' => 'newspaper', 'items' => $latestNews, 'tab' => 'news', 'more' => 'All news', 'empty' => 'No news has been published yet.', 'images' => false],
                            ['id' => 'home-events', 'title' => 'Events', 'icon' => 'calendar', 'items' => $latestEvents, 'tab' => 'event', 'more' => 'All events', 'empty' => 'No events have been published yet.', 'images' => true],
                        ] as $column)
                            <div class="card fade-in flex flex-col p-4 sm:p-6" aria-labelledby="{{ $column['id'] }}">
                                <div class="mb-2 flex items-center justify-between gap-3 px-3">
                                    <h3 id="{{ $column['id'] }}" class="flex items-center gap-3 text-lg font-bold text-ink">
                                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-white">
                                            <x-icon :name="$column['icon']" class="h-5 w-5" />
                                        </span>
                                        {{ __($column['title']) }}
                                    </h3>
                                    <a href="{{ route('news', ['tab' => $column['tab']]) }}"
                                        class="inline-flex min-h-touch items-center gap-1 text-sm font-semibold text-primary hover:text-primary-dark">
                                        {{ __($column['more']) }}<x-icon name="arrow-right" class="h-4 w-4" />
                                    </a>
                                </div>

                                @if($column['items']->isNotEmpty())
                                    <ul class="divide-y divide-line">
                                        @foreach($column['items'] as $item)
                                            <li class="py-1"><x-media-item :item="$item" :with-image="$column['images']" /></li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="px-3 py-8 text-center text-muted">{{ __($column['empty']) }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </section>

    {{-- Right to Information – a full-width photo banner under Ministers / Media Centre; opens the RTI page.
         Photo: config('site.rti_image'); an olive gradient from the left keeps the text readable. --}}
    @php
        $rtiImage = config('site.rti_image');
        $rtiImageUrl = $rtiImage && ! str_starts_with($rtiImage, 'http') ? asset($rtiImage) : $rtiImage;
    @endphp
    <a href="{{ route('rti') }}" id="home-rti"
        class="group relative isolate flex min-h-[11rem] items-center mb-5 overflow-hidden border-b-4 border-accent bg-primary-dark py-10 text-white md:mb-6 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-accent">
        @if($rtiImageUrl)
            <img src="{{ $rtiImageUrl }}" alt="" loading="lazy"
                class="absolute inset-0 -z-20 h-full w-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
        @endif
        <span class="absolute inset-0 -z-10 bg-gradient-to-r from-primary-dark via-primary-dark/85 to-primary-dark/25" aria-hidden="true"></span>
        {{-- soft gold glow on the left --}}
        <span class="absolute -left-16 -top-16 -z-10 h-64 w-64 rounded-full bg-accent/25 blur-3xl" aria-hidden="true"></span>

        <span class="shell fade-in flex min-w-0 flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <span class="flex min-w-0 items-center gap-4">
                <span class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-accent text-ink shadow-lift sm:flex">
                    <x-icon name="document-text" class="h-7 w-7" />
                </span>
                <span class="min-w-0">
                    <span class="inline-flex rounded-full bg-accent px-2.5 py-0.5 text-xs font-extrabold tracking-wider text-ink">RTI</span>
                    {{-- Bright yellow (brighter than the photo's antique gold) so the name stands out first --}}
                    <span class="mt-1.5 block text-2xl font-extrabold leading-tight text-[#FFD54A] [text-shadow:0_2px_6px_rgb(0_0_0/0.5)] sm:text-3xl">{{ __('Right to Information') }}</span>
                    <span class="mt-1 block max-w-xl text-sm text-white/85 sm:text-base">{{ __('Requesting information under the Right to Information Act, No. 12 of 2016') }}</span>
                </span>
            </span>
            <span class="inline-flex min-h-touch shrink-0 items-center gap-2 self-start rounded-full bg-white/15 px-5 font-semibold ring-1 ring-white/30 backdrop-blur transition group-hover:bg-accent group-hover:text-ink group-hover:ring-accent sm:self-center">
                {{ __('Learn more') }}<x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1" />
            </span>
        </span>
    </a>

    {{-- Pop-up opened by the "Land Extent Converter" tile --}}
    @if($tiles->contains('dialog', 'land-converter'))
        <x-land-converter />
    @endif

    {{-- 3. Statistics --}}
    <section id="stats" class="section bg-primary-dark" aria-labelledby="stats-title">
        <div class="shell">
            <x-section-heading id="stats-title" class="fade-in" :dark="true"
                eyebrow="Island-Wide Network" title="Our Work in Numbers" />

            <div @class([
                'grid gap-4 sm:grid-cols-2 lg:gap-6',
                'lg:grid-cols-3' => count($stats) === 3,
                'lg:grid-cols-4' => count($stats) >= 4,
            ])>
                @foreach($stats as $stat)
                    <div class="fade-in">
                        <x-stat-counter :value="$stat['value']" :label="$stat['label']" :icon="$stat['icon']" :suffix="$stat['suffix']" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- 4. Offices: map of every office + Head Office contact strip --}}
    @include('partials.office-map', ['officeMap' => $officeMap])

    @if($contact)
        {{-- <section class="bg-white pb-12 pt-2 md:pb-16" aria-label="{{ __('Contact the Head Office') }}">
            <div class="shell">
                <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @php
                        $items = [
                            'phone' => ['icon' => 'phone', 'label' => 'Call us', 'href' => isset($contact['phone']) ? 'tel:' . preg_replace('/[^\d+]/', '', $contact['phone']) : null],
                            'email' => ['icon' => 'mail', 'label' => 'Email us', 'href' => isset($contact['email']) ? 'mailto:' . $contact['email'] : null],
                            'address' => ['icon' => 'location-marker', 'label' => 'Head Office', 'href' => route('contact.head-office')],
                            'hours' => ['icon' => 'clock', 'label' => 'Office hours', 'href' => null],
                        ];
                    @endphp
                    @foreach($items as $key => $meta)
                        @continue(! isset($contact[$key]))
                        @php $tag = $meta['href'] ? 'a' : 'div'; @endphp
                        <li class="fade-in">
                            <{{ $tag }} @if($meta['href']) href="{{ $meta['href'] }}" @endif
                                class="flex h-full items-start gap-4 rounded-2xl border border-line bg-page p-5 transition {{ $meta['href'] ? 'hover:border-primary-light hover:shadow-soft' : '' }}">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary text-white">
                                    <x-icon :name="$meta['icon']" class="h-6 w-6" />
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-muted">{{ __($meta['label']) }}</span>
                                    <span class="mt-0.5 block whitespace-pre-line break-words font-semibold text-ink">{{ $contact[$key] }}</span>
                                </span>
                            </{{ $tag }}>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section> --}}
    @endif

    {{-- 5. Regional Office Progress – leaderboard of the top 6 regional offices (sample figures for now) --}}
    @if($leaderboard->isNotEmpty())
        @include('partials.progress-leaderboard')
    @endif

@endsection
