{{--
    The site logo. The file is set in config/site.php – change it there, nowhere else.

    <x-site-logo />                       main logo, header size (h-12 / md:h-14)
    <x-site-logo variant="white" />       for dark backgrounds (falls back to the main logo on a white chip)
    <x-site-logo variant="emblem" />      square emblem for small spaces
    <x-site-logo class="h-10" />          custom height (replaces the default height)
--}}
@props(['variant' => 'default', 'alt' => null])

@php
    $alt = $alt ?? __(config('site.name'));
    $src = match ($variant) {
        'white' => config('site.logo_white') ?: config('site.logo'),
        'emblem' => config('site.emblem') ?: config('site.logo'),
        default => config('site.logo'),
    };
    // A dark-background logo that is really the normal logo needs a light chip behind it
    $needsChip = $variant === 'white' && ! config('site.logo_white');
    $height = $attributes->has('class') ? '' : 'h-12 md:h-14';
@endphp

<span {{ $attributes->class([
    'inline-flex shrink-0 items-center',
    $height,
    'rounded-xl bg-white p-1.5' => $needsChip,
]) }}>
    <img src="{{ asset(str_replace(' ', '%20', $src)) }}" alt="{{ $alt }}" class="h-full w-auto max-w-full object-contain">
</span>
