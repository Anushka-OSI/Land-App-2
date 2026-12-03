{{--
    Site footer. Contact details come from Admin → Head Office → Office details,
    related organizations from Admin → Related Organizations, social media links from Admin → Social Media.
--}}
@php
    $ho = \App\Support\HeadOfficeDetails::class;

    $hoAddress = preg_replace('/\s*,?\s*\R\s*/u', ', ', (string) $ho::text('address'));
    $hoPhone = $ho::contact('phone');
    $hoEmail = $ho::contact('email');
    $hoLocation = $ho::location();

    $quickNav = [
        ['label' => 'Home', 'href' => route('home')],
        ['label' => 'About Us – Overview', 'href' => route('about.overview')],
        ['label' => 'Organization Charts', 'href' => route('about.organization-chart')],
        ['label' => 'Our Aims & Objectives', 'href' => route('about.aims')],
        ['label' => 'Title Registration (Bimsaviya)', 'href' => route('services.title-registration')],
        ['label' => 'Land Registration & Settlement', 'href' => route('services.land-registration')],
        ['label' => 'Media Centre', 'href' => route('news')],
        ['label' => 'FAQ', 'href' => route('faq')],
        ['label' => 'Downloads', 'href' => Route::has('downloads') ? route('downloads') : '#'],
        ['label' => 'Head Office', 'href' => route('contact.head-office')],
        ['label' => 'Regional Offices', 'href' => route('contact.regional-office')],
        ['label' => 'Inquiry', 'href' => route('contact.inquiry')],
    ];

    // Social media icons: Admin → Social Media (all four shown; linked once an address is entered)
    $social = \App\Support\SocialLinks::class;

    // "Last updated": the most recent change to any admin-managed content (cached for 10 minutes)
    $lastUpdated = \Illuminate\Support\Facades\Cache::remember('site.last_updated', 600, function () {
        return collect([
            \App\Models\News::max('updated_at'),
            \App\Models\Event::max('updated_at'),
            \App\Models\Faq::max('updated_at'),
            \App\Models\RegionalOffice::max('updated_at'),
            \App\Models\SiteSetting::max('updated_at'),
            \App\Models\RelatedLink::max('updated_at'),
        ])->filter()->map(fn ($d) => \Illuminate\Support\Carbon::parse($d))->max();
    });

    $headingClass = 'mb-4 text-base font-semibold text-white';
    $linkClass = 'inline-flex min-h-touch items-center gap-2 text-white/80 transition-colors hover:text-white sm:min-h-0 sm:py-1';
@endphp

<footer class="bg-primary-dark text-white" id="footer">
    <div class="shell grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-12 lg:gap-8 lg:py-16">

        {{-- Identity + contact --}}
        <div class="lg:col-span-3">
            <x-site-logo variant="white" class="h-14 max-w-full" />
            <p class="mt-4 max-w-sm text-white/80">
                {{ __('Securing land ownership rights for every Sri Lankan citizen through transparent and accessible land management services.') }}
            </p>

            @if($hoAddress || $hoPhone || $hoEmail)
                <ul class="mt-6 space-y-3">
                    @if($hoAddress)
                        <li class="flex items-start gap-3 text-white/80">
                            <x-icon name="location-marker" class="mt-0.5 h-5 w-5 text-primary-light" />
                            <span>{{ $hoAddress }}</span>
                        </li>
                    @endif
                    @if($hoPhone)
                        <li>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $hoPhone) }}" class="{{ $linkClass }} gap-3">
                                <x-icon name="phone" class="h-5 w-5 text-primary-light" />{{ $hoPhone }}
                            </a>
                        </li>
                    @endif
                    @if($hoEmail)
                        <li>
                            <a href="mailto:{{ $hoEmail }}" class="{{ $linkClass }} gap-3 break-all">
                                <x-icon name="mail" class="h-5 w-5 text-primary-light" />{{ $hoEmail }}
                            </a>
                        </li>
                    @endif
                </ul>
            @endif

            <ul class="mt-6 flex gap-2" aria-label="{{ __('Social media links') }}">
                @foreach($social::NETWORKS as $network => $label)
                    <li>
                        @if($url = $social::url($network))
                            <a href="{{ $url }}" target="_blank" rel="noopener"
                                class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-accent hover:text-ink"
                                aria-label="{{ $label }} {{ __('(opens in a new tab)') }}">
                                <svg viewBox="0 0 24 24" class="h-5 w-5" aria-hidden="true">{!! $social::ICONS[$network] !!}</svg>
                            </a>
                        @else
                            {{-- No address yet (Admin → Social Media): icon only, not a link --}}
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white/70"
                                title="{{ $label }}" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="h-5 w-5">{!! $social::ICONS[$network] !!}</svg>
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Quick navigation --}}
        <nav class="lg:col-span-3" aria-labelledby="footer-quick-nav">
            <h2 id="footer-quick-nav" class="{{ $headingClass }}">{{ __('Quick Navigation') }}</h2>
            <ul class="grid grid-cols-1 gap-x-4 sm:grid-cols-2 lg:grid-cols-1">
                @foreach($quickNav as $link)
                    <li>
                        <a href="{{ $link['href'] }}" class="{{ $linkClass }}">
                            <x-icon name="chevron-right" class="h-4 w-4 text-primary-light" />{{ __($link['label']) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Related government organizations – Admin → Related Organizations (column kept empty until one is added) --}}
        @php $relatedLinks = \App\Models\RelatedLink::published()->get(); @endphp
        @if($relatedLinks->isEmpty())
            <div class="hidden lg:col-span-3 lg:block" aria-hidden="true"></div>
        @else
            <nav class="lg:col-span-3" aria-labelledby="footer-related">
                <h2 id="footer-related" class="{{ $headingClass }}">{{ __('Related Government Organizations') }}</h2>
                <ul>
                    @foreach($relatedLinks as $org)
                        <li>
                            <a href="{{ $org->url }}" target="_blank" rel="noopener" class="{{ $linkClass }}">
                                <x-icon name="external-link" class="h-4 w-4 text-primary-light" />
                                <span>{{ $org->textIn('name') }}<span class="sr-only"> {{ __('(opens in a new tab)') }}</span></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif

        {{-- Map --}}
        <div class="md:col-span-2 lg:col-span-3">
            <h2 class="{{ $headingClass }}">{{ __('Find Us') }}</h2>
            @if($hoLocation)
                <div class="aspect-video overflow-hidden rounded-2xl bg-white/10">
                    <iframe class="h-full w-full border-0"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d700.1994618244074!2d79.9161883216628!3d6.899417767364109!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae259e51154522b%3A0xf82be5a9f9b4dfb4!2sDepartment%20of%20Land%20Title%20Settlement!5e0!3m2!1sen!2slk!4v1796273637863!5m2!1sen!2slk"
                        allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
                        title="{{ __('Department of Land Title Settlement location') }}"></iframe>
                </div>
                <a class="ui-btn-accent mt-4" target="_blank" rel="noopener"
                    href="{{ \App\Support\OfficeLocations::directionsUrl($hoLocation[0], $hoLocation[1]) }}">
                    <x-icon name="map" class="h-5 w-5" />{{ __('Get directions') }}
                </a>
            @endif
            <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-sm text-white/90">
                <x-icon name="users" class="h-4 w-4 text-primary-light" />
                {!! __('Visitors: <strong>106,661+</strong>') !!}
            </p>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t border-white/10">
        <div class="shell flex flex-col gap-3 pb-20 pt-5 md:pb-5 md:pr-24 text-sm text-white/80 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <p>&copy; {{ date('Y') }} {{ __('Department of Land Title Settlement, Sri Lanka. All rights reserved.') }}</p>
                @if($lastUpdated)
                    <p>{{ __('Last updated') }}: <time datetime="{{ $lastUpdated->toDateString() }}">{{ $lastUpdated->translatedFormat('d M Y') }}</time></p>
                @endif
            </div>
            {{-- TODO: these pages do not exist yet --}}
            <ul class="flex flex-wrap gap-x-5 gap-y-1">
                <li><a href="#" class="inline-flex min-h-touch items-center hover:text-white">{{ __('Privacy Policy') }}</a></li>
                <li><a href="#" class="inline-flex min-h-touch items-center hover:text-white">{{ __('Terms of Use') }}</a></li>
                <li><a href="#" class="inline-flex min-h-touch items-center hover:text-white">{{ __('Accessibility') }}</a></li>
                <li><a href="#" class="inline-flex min-h-touch items-center hover:text-white">{{ __('Sitemap') }}</a></li>
            </ul>
        </div>
    </div>
</footer>
