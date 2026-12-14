{{--
    Homepage: "Top Performing Regional Offices" leaderboard under the office map.
    A dark olive stage with soft light rays: the top 3 stand on a podium (2nd · 1st · 3rd) under
    gold / silver / bronze crowns, and the podium blocks fade into the background with a large
    "1st / 2nd / 3rd". Ranks 4–6 sit in a row below. Every place also shows its number, so the
    rank never depends on colour alone.

    Needs $leaderboard (rows: english_name, sinhala_name, total, rank) and $leaderboardMeta – HomeController.
--}}
@php
    $top = $leaderboard->take(3);
    $rest = $leaderboard->slice(3);

    // Per place: crown colours (light → dark), gem colour, podium order and height, ordinal
    $places = [
        1 => ['metal' => ['#FFE27A', '#F2B92B', '#B9801A'], 'gem' => '#E0475B', 'order' => 'order-2', 'podium' => 'h-28 sm:h-44 lg:h-52', 'crown' => 'w-16 sm:w-24 lg:w-28', 'ordinal' => '1st', 'badge' => 'bg-[#F2B92B]'],
        2 => ['metal' => ['#F4F6F8', '#C3CAD2', '#8A939E'], 'gem' => '#2BB673', 'order' => 'order-1', 'podium' => 'h-20 sm:h-32 lg:h-36', 'crown' => 'w-12 sm:w-16 lg:w-20', 'ordinal' => '2nd', 'badge' => 'bg-[#C3CAD2]'],
        3 => ['metal' => ['#F3C9A0', '#C98B56', '#8E5A2E'], 'gem' => '#F2B92B', 'order' => 'order-3', 'podium' => 'h-16 sm:h-24 lg:h-28', 'crown' => 'w-12 sm:w-16 lg:w-20', 'ordinal' => '3rd', 'badge' => 'bg-[#C98B56]'],
    ];
@endphp

<section class="lb-stage relative isolate overflow-hidden py-14 text-white md:py-20" id="regional-progress" aria-labelledby="regional-progress-title">
    {{-- Background: light rays behind 1st place + a soft gold glow (decorative) --}}
    <div class="lb-rays pointer-events-none absolute left-1/2 top-[42%] -z-10 aspect-square w-[160%] sm:w-[110%] lg:w-[80%]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-40 bg-gradient-to-t from-black/25 to-transparent" aria-hidden="true"></div>

    <div class="shell">
        <div class="mb-10 flex flex-col items-center gap-3 text-center lg:mb-14">
            <p class="text-sm font-semibold uppercase tracking-wider text-accent">{{ __('Regional Progress') }}</p>
            <h2 id="regional-progress-title" class="text-2xl font-bold leading-tight sm:text-3xl">{{ __('Top Performing Regional Offices') }}</h2>
            <div class="flex flex-wrap items-center justify-center gap-2">
                @if($leaderboardMeta['period'])
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-sm font-semibold ring-1 ring-white/20">
                        <x-icon name="calendar" class="h-4 w-4 text-accent" />{{ $leaderboardMeta['period'] }}
                    </span>
                @endif
                @if($leaderboardMeta['sample'])
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-accent/15 px-3 py-1 text-sm font-semibold text-[#FFE27A] ring-1 ring-accent/40">
                        <x-icon name="information-circle" class="h-4 w-4" />{{ __('Sample data') }}
                    </span>
                @endif
            </div>
        </div>

        {{-- 1–3: crowns + podium (2nd · 1st · 3rd at every width) --}}
        <ol class="mx-auto grid max-w-4xl grid-cols-3 items-end gap-2 sm:gap-4" aria-label="{{ __('Top 3 regional offices') }}">
            @foreach($top as $o)
                @php $p = $places[$o['rank']]; $first = $o['rank'] === 1; $gid = 'lb-crown-' . $o['rank']; @endphp
                <li class="fade-in flex min-w-0 flex-col items-center {{ $p['order'] }}">
                    {{-- Crown --}}
                    <svg viewBox="0 0 64 52" class="{{ $p['crown'] }} {{ $first ? 'lb-float' : '' }} drop-shadow-[0_8px_18px_rgba(0,0,0,0.35)]" aria-hidden="true">
                        <defs>
                            <linearGradient id="{{ $gid }}" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="{{ $p['metal'][0] }}" />
                                <stop offset=".55" stop-color="{{ $p['metal'][1] }}" />
                                <stop offset="1" stop-color="{{ $p['metal'][2] }}" />
                            </linearGradient>
                        </defs>
                        <path d="M8 40 5 15l13.5 11L32 7l13.5 19L59 15l-3 25Z" fill="url(#{{ $gid }})" />
                        <rect x="7" y="40" width="50" height="8" rx="3" fill="url(#{{ $gid }})" />
                        <rect x="7" y="40" width="50" height="2.5" rx="1.2" fill="#000" opacity=".12" />
                        <circle cx="5" cy="15" r="3.6" fill="url(#{{ $gid }})" />
                        <circle cx="32" cy="7" r="4" fill="url(#{{ $gid }})" />
                        <circle cx="59" cy="15" r="3.6" fill="url(#{{ $gid }})" />
                        {{-- Gem --}}
                        <path d="M32 21l7 7-7 8-7-8Z" fill="{{ $p['gem'] }}" />
                        <path d="M32 21l7 7h-14Z" fill="#fff" opacity=".35" />
                        <circle cx="20" cy="44" r="1.6" fill="#fff" opacity=".55" />
                        <circle cx="32" cy="44" r="1.6" fill="#fff" opacity=".55" />
                        <circle cx="44" cy="44" r="1.6" fill="#fff" opacity=".55" />
                    </svg>

                    {{-- Rank number (also for screen readers) --}}
                    <span class="mt-2 flex items-center justify-center rounded-full font-extrabold text-ink shadow-lift ring-4 ring-white/15 {{ $p['badge'] }} {{ $first ? 'h-10 w-10 text-lg sm:h-12 sm:w-12 sm:text-xl' : 'h-8 w-8 text-sm sm:h-10 sm:w-10 sm:text-base' }}"
                        aria-label="{{ __('Rank :rank', ['rank' => $o['rank']]) }}">{{ $o['rank'] }}</span>

                    @php $name = app()->getLocale() === 'si' ? ($o['sinhala_name'] ?: $o['english_name']) : ($o['english_name'] ?: $o['sinhala_name']); @endphp
                    <h3 class="mt-3 px-1 text-center font-bold leading-snug [text-shadow:0_2px_8px_rgb(0_0_0/0.35)] {{ $first ? 'text-sm text-[#FFE27A] sm:text-xl lg:text-2xl' : 'text-xs sm:text-base lg:text-lg' }}">{{ $name !== '' ? $name : '—' }}</h3>
                    <span class="mt-1 text-xs font-semibold text-white/75">{{ number_format((float) $o['total']) }}</span>
                    @if($first)
                        <span class="mt-1 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/70 sm:text-xs">{{ __('Top office') }}</span>
                    @endif

                    {{-- Podium block: fades into the stage, with a large faint ordinal --}}
                    <div class="lb-podium relative mt-4 flex w-full items-start justify-center overflow-hidden rounded-t-2xl {{ $p['podium'] }} {{ $first ? 'lb-podium--first' : '' }}" aria-hidden="true">
                        <span class="mt-2 select-none font-black italic leading-none tracking-tight text-white/[0.12] sm:mt-4 {{ $first ? 'text-5xl sm:text-7xl lg:text-8xl' : 'text-3xl sm:text-5xl lg:text-6xl' }}">{{ $p['ordinal'] }}</span>
                    </div>
                </li>
            @endforeach
        </ol>

        {{-- 4–6: the next three --}}
        @if($rest->isNotEmpty())
            <ol start="4" class="fade-in mx-auto mt-8 grid max-w-4xl gap-2 sm:grid-cols-3 sm:gap-4" aria-label="{{ __('Next 3 regional offices') }}">
                @foreach($rest as $o)
                    <li class="flex items-center gap-3 rounded-xl bg-white/[0.06] px-4 py-3 ring-1 ring-white/10 transition hover:bg-white/10">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10 font-extrabold text-white ring-1 ring-white/20"
                            aria-label="{{ __('Rank :rank', ['rank' => $o['rank']]) }}">{{ $o['rank'] }}</span>
                        @php $name = app()->getLocale() === 'si' ? ($o['sinhala_name'] ?: $o['english_name']) : ($o['english_name'] ?: $o['sinhala_name']); @endphp
                        <span class="min-w-0 flex-1 font-semibold leading-snug text-white/90">{{ $name !== '' ? $name : '—' }}</span>
                        <span class="text-sm font-bold text-accent">{{ number_format((float) $o['total']) }}</span>
                        <x-icon name="trophy" class="ml-auto h-5 w-5 shrink-0 text-white/30" :stroke="1.75" />
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</section>
