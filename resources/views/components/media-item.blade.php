{{--
    One row in the homepage News / Events columns: date badge (or photo), title and a one-line excerpt.
    The whole row is a single link.

    <x-media-item :item="$item" />                 news: date badge
    <x-media-item :item="$item" :with-image="true" />  events: photo thumbnail (icon when none)
--}}
@props(['item', 'withImage' => false])

@php $date = $item['date'] ? \Illuminate\Support\Carbon::parse($item['date']) : null; @endphp

<a href="{{ $item['url'] }}" class="group flex gap-4 rounded-xl p-3 transition-colors hover:bg-primary-tint">
    @if($withImage)
        <span class="relative h-16 w-20 shrink-0 overflow-hidden rounded-lg bg-primary-tint sm:h-20 sm:w-28">
            @if(! empty($item['image']))
                <img src="{{ $item['image'] }}" alt="" loading="lazy"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105 motion-reduce:transition-none">
            @else
                <span class="flex h-full items-center justify-center text-primary-light" aria-hidden="true">
                    <x-icon name="photograph" class="h-8 w-8" stroke="1.5" />
                </span>
            @endif
        </span>
    @elseif($date)
        <time datetime="{{ $date->toDateString() }}"
            class="flex min-w-[3.5rem] shrink-0 flex-col items-center justify-center self-start rounded-lg bg-primary-tint px-2 py-1.5 text-center text-primary-dark group-hover:bg-white">
            <span class="text-xl font-extrabold leading-none">{{ $date->format('d') }}</span>
            <span class="mt-1 text-sm font-semibold leading-none">{{ $date->translatedFormat('M') }}</span>
        </time>
    @endif

    <span class="min-w-0 self-center">
        @if($withImage && $date)
            <time datetime="{{ $date->toDateString() }}" class="block text-sm font-semibold text-primary">{{ $date->translatedFormat('d M Y') }}</time>
        @endif
        <span class="line-clamp-2 font-semibold leading-snug text-ink group-hover:text-primary-dark" lang="{{ $item['language'] }}">{{ $item['title'] }}</span>
        @if(! empty($item['excerpt']))
            <span class="mt-0.5 line-clamp-1 text-sm text-muted" lang="{{ $item['language'] }}">{{ $item['excerpt'] }}</span>
        @endif
    </span>
</a>
