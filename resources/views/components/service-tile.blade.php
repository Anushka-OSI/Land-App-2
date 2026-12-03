{{--
    One compact "Popular Services" tile: icon on the left, title and a short description beside it.
    The whole tile is a single link (or a button, for a tile that opens a pop-up – 'dialog' in the config).
    Data comes from config/service-tiles.php – see that file to add or remove tiles.

    <x-service-tile :tile="$tile" />
--}}
@props(['tile'])

@php
    // Full class names written out so Tailwind includes them (no string building).
    $colors = [
        'teal' => ['circle' => 'bg-tile-teal', 'hover' => 'hover:border-tile-teal hover:bg-tile-teal/10 focus-visible:border-tile-teal', 'arrow' => 'text-tile-teal'],
        'amber' => ['circle' => 'bg-tile-amber', 'hover' => 'hover:border-tile-amber hover:bg-tile-amber/10 focus-visible:border-tile-amber', 'arrow' => 'text-tile-amber'],
        'terracotta' => ['circle' => 'bg-tile-terracotta', 'hover' => 'hover:border-tile-terracotta hover:bg-tile-terracotta/10 focus-visible:border-tile-terracotta', 'arrow' => 'text-tile-terracotta'],
        'slate' => ['circle' => 'bg-tile-slate', 'hover' => 'hover:border-tile-slate hover:bg-tile-slate/10 focus-visible:border-tile-slate', 'arrow' => 'text-tile-slate'],
        'plum' => ['circle' => 'bg-tile-plum', 'hover' => 'hover:border-tile-plum hover:bg-tile-plum/10 focus-visible:border-tile-plum', 'arrow' => 'text-tile-plum'],
        'leaf' => ['circle' => 'bg-tile-leaf', 'hover' => 'hover:border-tile-leaf hover:bg-tile-leaf/10 focus-visible:border-tile-leaf', 'arrow' => 'text-tile-leaf'],
    ];
    $c = $colors[$tile['color'] ?? 'teal'] ?? $colors['teal'];
    $dialog = $tile['dialog'] ?? null;          // opens a pop-up instead of a page
    $external = isset($tile['url']);
    $url = $dialog ? null : ($tile['url'] ?? route($tile['route']));
    $tag = $dialog ? 'button' : 'a';
    $image = $tile['image'] ?? null;            // optional background photo
    // spaces in file names are encoded so the browser always finds the file
    $imageUrl = $image ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset(str_replace(' ', '%20', $image))) : null;
@endphp

<{{ $tag }}
    @if($dialog) type="button" data-dialog-open="{{ $dialog }}" aria-haspopup="dialog" aria-controls="{{ $dialog }}"
    @else href="{{ $url }}" @if($external) target="_blank" rel="noopener" @endif
    @endif
    class="group relative isolate flex h-full w-full items-center gap-4 overflow-hidden rounded-2xl border-2 border-transparent p-4 text-left shadow-soft transition duration-300 hover:-translate-y-0.5 hover:shadow-lift motion-reduce:transition-none motion-reduce:hover:translate-y-0 {{ $image ? 'bg-primary-dark' : 'bg-white' }} {{ $c['hover'] }}">
    @if($image)
        {{-- Background photo, darkened on the text side so the white text stays readable --}}
        <img src="{{ $imageUrl }}" alt="" loading="lazy" decoding="async"
            class="absolute inset-0 -z-10 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105 motion-reduce:transition-none">
        <span class="absolute inset-0 -z-10 bg-gradient-to-r from-black/55 via-black/30 to-transparent" aria-hidden="true"></span>
    @endif
    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-white transition-transform duration-300 group-hover:scale-110 motion-reduce:transition-none {{ $c['circle'] }}">
        <x-icon :name="$tile['icon']" class="h-5 w-5" />
    </span>

    <span class="flex min-w-0 flex-1 flex-col">
        <span class="font-bold leading-snug {{ $image ? 'text-white [text-shadow:0_1px_4px_rgb(0_0_0/0.85)]' : 'text-ink' }}">{{ __($tile['title']) }}</span>        {{-- <span class="mt-0.5 line-clamp-2 text-sm {{ $image ? 'text-white [text-shadow:0_1px_4px_rgb(0_0_0/0.85)]' : 'text-muted' }}">{{ __($tile['description']) }}</span> --}}
    </span>

    <x-icon name="arrow-right" class="h-5 w-5 shrink-0 transition-transform group-hover:translate-x-1 motion-reduce:transition-none {{ $image ? 'text-white drop-shadow' : $c['arrow'] }}" />
    @if($external)<span class="sr-only">{{ __('(opens in a new tab)') }}</span>@endif
</{{ $tag }}>
