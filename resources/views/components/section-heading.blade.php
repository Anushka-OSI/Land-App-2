{{--
    Section heading: small eyebrow, title, optional one-line subtitle, optional link on the right.

    <x-section-heading eyebrow="What We Offer" title="Popular Services" id="services-title" />
    <x-section-heading title="Latest News" :link="route('news')" link-label="View all" align="left" />

    Strings are passed in English and translated here.
--}}
@props([
    'title',
    'eyebrow' => null,
    'subtitle' => null,
    'id' => null,
    'align' => 'center',
    'link' => null,
    'linkLabel' => 'View all',
    'dark' => false,
])

@php $center = $align === 'center' && ! $link; @endphp

<div {{ $attributes->class([
    'mb-8 md:mb-10',
    'mx-auto max-w-2xl text-center' => $center,
    'flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between' => $link,
]) }}>
    <div>
        @if($eyebrow)
            <p @class([
                'mb-2 text-sm font-semibold uppercase tracking-wider',
                'text-primary' => ! $dark,
                'text-primary-light' => $dark,
            ])>{{ __($eyebrow) }}</p>
        @endif
        <h2 @if($id) id="{{ $id }}" @endif @class([
            'text-2xl font-bold leading-tight sm:text-3xl lg:text-4xl',
            'text-ink' => ! $dark,
            'text-white' => $dark,
        ])>{{ __($title) }}</h2>
        @if($subtitle)
            <p @class([
                'mt-3 text-base sm:text-lg',
                'text-muted' => ! $dark,
                'text-white/80' => $dark,
            ])>{{ __($subtitle) }}</p>
        @endif
    </div>

    @if($link)
        <a href="{{ $link }}" class="ui-btn-outline shrink-0 self-start sm:self-auto">
            {{ __($linkLabel) }}
            <x-icon name="arrow-right" class="h-5 w-5" />
        </a>
    @endif
</div>
