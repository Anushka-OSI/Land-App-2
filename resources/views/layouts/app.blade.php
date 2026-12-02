<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('The Department of Land Title Settlement of Sri Lanka – providing title registration and land settlement services across all districts.') }}">
    <meta name="keywords" content="land title settlement, Sri Lanka, title registration, land settlement, department">
    <meta name="author" content="{{ __('Department of Land Title Settlement') }}">
    <meta property="og:title" content="{{ __('Department of Land Title Settlement | Sri Lanka') }}">
    <meta property="og:description" content="{{ __('A settled title for every land. Official website of the Department of Land Title Settlement, Sri Lanka.') }}">
    <title>@yield('title', __('Department of Land Title Settlement | Sri Lanka'))</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/national-emblem.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/national-emblem.webp') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&family=Noto+Sans+Sinhala:wght@400..800&family=Noto+Sans+Tamil:wght@400..800&display=swap" rel="stylesheet">

    <script>document.documentElement.classList.add('js');</script>

    {{-- New theme first (public/css/theme.css – compiled by Tailwind from resources/css/app.css with
         `npm run build`, and committed), then legacy page styles – removed page by page as pages move over --}}
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ @filemtime(public_path('css/theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/language.css') }}">
    <link rel="stylesheet" href="{{ asset('css/event-calendar.css') }}">

    @stack('styles')
</head>
<body class="locale-{{ app()->getLocale() }}{{ $languageChosen ?? true ? '' : ' has-language-gate' }}">

    {{-- First visit: choose Sinhala / Tamil / English --}}
    @unless($languageChosen ?? true)
        @include('partials.language-chooser')
    @endunless

    <a href="#main-content" class="skip-link">{{ __('Skip to main content') }}</a>

    {{-- Top Info Bar --}}
    @include('partials.topbar')

    {{-- Navigation --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main id="main-content" tabindex="-1" class="focus:outline-none">
        @yield('content')
    </main>

    {{-- Event Calendar: tab on the right side of every page, opens a full-screen calendar --}}
    @include('partials.event-calendar')

    {{-- Footer --}}
    <x-footer />

    {{-- Back to Top --}}
    <button type="button" data-back-to-top aria-label="{{ __('Back to top') }}" tabindex="-1"
        class="pointer-events-none fixed bottom-5 right-5 z-[950] inline-flex h-12 w-12 translate-y-4 items-center justify-center rounded-full bg-primary text-white opacity-0 shadow-lift transition duration-300 hover:-translate-y-0.5 hover:bg-primary-dark md:bottom-8 md:right-8">
        <x-icon name="chevron-up" class="h-6 w-6" stroke="2.5" />
    </button>

    {{-- App JS --}}
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/theme.js') }}?v={{ @filemtime(public_path('js/theme.js')) }}" defer></script>
    <script src="{{ asset('js/event-calendar.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
