{{--
    Animated statistic (counts up when scrolled into view – public/js/theme.js).
    The final number is in the HTML, so it is correct without JavaScript and for screen readers.

    <x-stat-counter :value="2800000" suffix="+" label="Land Parcels Registered" icon="map" />
--}}
@props(['value', 'label', 'icon' => 'office-building', 'suffix' => ''])

@php
    // Short form for big numbers: 2,800,000 → 2.8M
    $short = function (int $n) {
        if ($n >= 1_000_000) return rtrim(rtrim(number_format($n / 1_000_000, 1), '0'), '.') . 'M';
        if ($n >= 10_000) return rtrim(rtrim(number_format($n / 1_000, 1), '0'), '.') . 'K';
        return number_format($n);
    };
@endphp

<div class="flex items-center gap-4 rounded-2xl bg-white/10 p-5 ring-1 ring-white/15 sm:p-6">
    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-accent text-ink">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>
    <div>
        <p class="text-3xl font-extrabold leading-none text-white sm:text-4xl">
            <span data-count-to="{{ (int) $value }}">{{ $short((int) $value) }}</span>{{ $suffix }}
        </p>
        <p class="mt-2 text-sm font-medium text-white/85 sm:text-base">{{ $label }}</p>
    </div>
</div>
