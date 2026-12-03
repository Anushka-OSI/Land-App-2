{{--
    Homepage hero: landscape photo (config('site.hero_image')) under an olive gradient,
    headline, subtitle, the Status Tracking button and – on top of the photo – the latest
    Announcements (Admin → News & Announcements, type "Announcement").
    Gentle motion: slow photo zoom, contour lines drawing in, staggered entrance, a gold shimmer on
    the name and a shine on the button – styles in resources/css/app.css ("Homepage hero").

    <x-hero :announcements="$announcements" />   (items: title, date, url, language)
--}}
@props(['announcements' => collect()])

@php
    $image = config('site.hero_image');
    $imageUrl = $image && ! str_starts_with($image, 'http') ? asset($image) : $image;
    $hasAnnouncements = $announcements->isNotEmpty();
@endphp

<section class="relative isolate overflow-hidden bg-primary-dark" aria-labelledby="hero-title">
    @if($imageUrl)
        <img src="{{ $imageUrl }}" alt="" class="hero-kenburns absolute inset-0 -z-20 h-full w-full object-cover" fetchpriority="high">
    @endif
    {{-- Olive gradient keeps white text readable on any photo --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-primary-dark via-primary-dark/90 to-primary/50" aria-hidden="true"></div>

    {{-- Decoration (animations: resources/css/app.css "Homepage hero"; all off for reduced motion):
         survey contour lines that draw themselves in + two slow-drifting gold glows --}}
    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <span class="hero-glow absolute -left-24 top-1/4 h-72 w-72 rounded-full bg-accent/20 blur-3xl"></span>
        <span class="hero-glow hero-glow--late absolute -bottom-24 right-1/4 h-80 w-80 rounded-full bg-primary-light/25 blur-3xl"></span>
        <svg class="hero-contours absolute -right-40 top-1/2 h-[140%] w-auto -translate-y-1/2 text-white sm:-right-24 lg:right-0" viewBox="0 0 800 800" fill="none">
            <g transform="translate(430 400)" stroke="currentColor" stroke-width="1.2" stroke-linecap="round">
                @foreach([0.55, 0.95, 1.35, 1.75, 2.15, 2.55, 2.95, 3.35] as $i => $k)
                    <path pathLength="1" vector-effect="non-scaling-stroke" style="--i: {{ $i }}"
                        transform="rotate({{ $i * 7 }}) scale({{ $k }})"
                        d="M-100-20C-95-80-20-110 40-95S130-10 105 45 0 115-55 90-104 20-100-20Z" />
                @endforeach
            </g>
        </svg>
    </div>

    <div @class([
        'shell py-14 sm:py-20 lg:py-24',
        'grid items-center gap-10 lg:grid-cols-12 lg:gap-12' => $hasAnnouncements,
    ])>
        <div @class(['max-w-3xl', 'lg:col-span-6 xl:col-span-7' => $hasAnnouncements])>
            <p class="hero-in mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-semibold text-white ring-1 ring-white/20">
                <img src="{{ asset('images/national-emblem.webp') }}" alt="" class="h-4 w-4 shrink-0 object-contain" aria-hidden="true">
                {{ __('Official Government Portal of Sri Lanka') }}
            </p>

            <h1 id="hero-title" class="hero-in hero-title text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl [&_.highlight]:text-accent"
                style="--d: .12s; font-size: {{ app()->getLocale() === 'en' ? 'clamp(1.75rem, 3.5vw, 2.8rem)' : 'clamp(1.5rem, 3vw, 2.4rem)' }};">
                {!! __('Department of<br> <span class="highlight">Land Title Settlement</span>') !!}
            </h1>

            <p style="--d: .24s" class="hero-in mt-4 max-w-2xl text-base text-white/90 sm:text-lg">
                {{ __('Securing land ownership rights for every Sri Lankan citizen through transparent title registration and land settlement services across all 25 districts.') }}
            </p>

            <div class="hero-in mt-8" style="--d: .36s">
                <a href="{{ route('find') }}" class="ui-btn-accent hero-shine relative overflow-hidden" id="hero-cta-find-land">
                    <x-icon name="search" class="h-5 w-5" />
                    {{ __('Bimsaviya Status Tracking') }}
                </a>
            </div>
        </div>

        {{-- Latest announcements, on top of the photo --}}
        @if($hasAnnouncements)
            <aside class="hero-in hero-in--side lg:col-span-6 xl:col-span-5" style="--d: .3s" aria-labelledby="hero-announcements-title">
                {{-- Glass panel: a dark olive tint (keeps white text at AA contrast over any part of the photo),
                     strong blur of the photo behind it, a thin light border and a soft top highlight. --}}
                <div class="relative overflow-hidden rounded-3xl border border-white/25 bg-primary-dark/60 text-white shadow-lift backdrop-blur-xl backdrop-saturate-150 [box-shadow:inset_0_1px_0_rgb(255_255_255/0.25),0_12px_32px_rgb(31_41_55/0.25)]">
                    {{-- light sheen across the top of the glass --}}
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-white/15 to-transparent" aria-hidden="true"></div>

                    <div class="relative flex flex-wrap items-center justify-between gap-3 border-b border-white/15 px-5 py-4">
                        <h2 id="hero-announcements-title" class="flex items-center gap-3 text-lg font-bold">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent text-ink shadow-soft">
                                <x-icon name="speakerphone" class="h-5 w-5" />
                            </span>
                            {{ __('Announcements') }}
                        </h2>
                        <a href="{{ route('news', ['tab' => 'announcements']) }}"
                            class="inline-flex min-h-touch shrink-0 items-center gap-1 rounded-full px-3 text-sm font-semibold text-white ring-1 ring-white/30 transition-colors hover:bg-white/15">
                            {{ __('View all') }}<x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>

                    <ul class="relative divide-y divide-white/15">
                        @foreach($announcements as $item)
                            @php $date = \Illuminate\Support\Carbon::parse($item['date']); @endphp
                            <li>
                                <a href="{{ $item['url'] }}" class="group flex gap-4 px-5 py-3.5 transition-colors hover:bg-white/10">
                                    <time datetime="{{ $date->toDateString() }}"
                                        class="flex min-w-[3rem] shrink-0 flex-col items-center self-start rounded-xl bg-white/15 px-2 py-1 text-center ring-1 ring-white/20">
                                        <span class="text-lg font-extrabold leading-none">{{ $date->format('d') }}</span>
                                        <span class="mt-0.5 text-sm font-semibold leading-none">{{ $date->translatedFormat('M') }}</span>
                                    </time>
                                    <span class="line-clamp-2 self-center font-semibold leading-snug text-white group-hover:underline group-hover:decoration-accent group-hover:underline-offset-4"
                                        lang="{{ $item['language'] }}">{{ $item['title'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        @endif
    </div>
</section>
