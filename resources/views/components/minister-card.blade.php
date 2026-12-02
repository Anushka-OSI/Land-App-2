{{--
    One person in "Our Ministers" (Admin → Ministers): a square photo (rounded corners)
    with the name and post centred underneath.

    <x-minister-card :minister="$minister" />
--}}
@props(['minister'])

@php
    $name = $minister->textIn('name');
    $post = $minister->textIn('designation');
@endphp

<article class="flex h-full flex-col items-center rounded-2xl bg-page p-4 text-center lg:bg-transparent lg:px-1 lg:py-2.5">
    @if($minister->photo_url)
        <img src="{{ $minister->photo_url }}" alt="{{ $name }}" loading="lazy" width="208" height="208"
            class="aspect-square w-28 shrink-0 rounded-2xl object-cover ring-4 ring-primary-tint sm:w-24 lg:w-48 xl:w-52">
    @else
        <span class="flex aspect-square w-28 shrink-0 items-center justify-center rounded-2xl bg-primary-tint text-2xl font-bold text-primary-dark ring-4 ring-primary-tint sm:w-24 lg:w-48 xl:w-52"
            role="img" aria-label="{{ $name }}">{{ $minister->initials }}</span>
    @endif

    <h3 class="mt-2 font-bold leading-snug text-ink">{{ $name }}</h3>
    <p class="mt-1 text-sm font-medium leading-snug text-primary">{{ $post }}</p>
</article>
