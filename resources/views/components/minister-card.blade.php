{{--
    One person in "Our Ministers" (Admin → Ministers): a square photo (rounded corners)
    with the name and post centred underneath.

    <x-minister-card :minister="$minister" />
--}}
@props(['minister', 'featured' => false])

@php
    $name = $minister->textIn('name');
    $post = $minister->textIn('designation');
@endphp

<article @class([
    'minister-card flex h-full rounded-2xl p-4 lg:bg-transparent lg:px-1 lg:py-2.5',
    'minister-card--featured flex-row items-center gap-4 border border-line bg-primary-tint text-left sm:flex-col sm:gap-0 sm:bg-page sm:text-center lg:border-0 lg:bg-transparent' => $featured,
    'flex-col items-center bg-page text-center' => ! $featured,
])>
    @if($minister->photo_url)
        <img src="{{ $minister->photo_url }}" alt="{{ $name }}" loading="lazy" width="208" height="208"
            @class([
                'minister-photo aspect-square shrink-0 rounded-2xl object-cover ring-4 ring-primary-tint',
                'w-20 sm:w-24 lg:w-48 xl:w-52' => $featured,
                'w-28 sm:w-24 lg:w-48 xl:w-52' => ! $featured,
            ])>
    @else
        <span @class([
            'minister-photo flex aspect-square shrink-0 items-center justify-center rounded-2xl bg-primary-tint text-2xl font-bold text-primary-dark ring-4 ring-primary-tint',
            'w-20 sm:w-24 lg:w-48 xl:w-52' => $featured,
            'w-28 sm:w-24 lg:w-48 xl:w-52' => ! $featured,
        ])
            role="img" aria-label="{{ $name }}">{{ $minister->initials }}</span>
    @endif

    <div @class(['min-w-0', 'sm:mt-2' => $featured, 'mt-2' => ! $featured])>
        <h3 class="font-bold leading-snug text-ink">{{ $name }}</h3>
        <p class="mt-1 text-sm font-medium leading-snug text-primary">{{ $post }}</p>
    </div>
</article>
