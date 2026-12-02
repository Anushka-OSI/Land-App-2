@extends('layouts.app')

@section('title', __('Overview | About Us | Department of Land Title Settlement'))

@section('content')
    @php $vm = \App\Support\VisionMission::class; @endphp

    {{-- Banner --}}
    @include('partials.page-banner', [
        'title' => __('Overview'),
        'subtitle' => __('Our Vision, Mission, and Statutory Mandate for Land Administration in Sri Lanka'),
        'parent' => __('About Us'),
        'parentUrl' => route('about'),
        'showSubnav' => true
    ])

    <div class="about-page-content">
        <div class="container">
<section class="about-narrative-section reveal">
                <div class="narrative-box">
                    <div class="narrative-header">
                        <span class="section-label">{{ __('Department Background') }}</span>
                        <h2 class="section-title">{{ __('Safeguarding Land Ownership Since 1931') }}</h2>
                    </div>
                    <div class="narrative-body">
                        <p>
                            {!! __('The <strong>Department of Land Title Settlement</strong> is the principal government institution tasked with defining, investigating, and confirming ownership rights across all state and private lands in the Democratic Socialist Republic of Sri Lanka.') !!}
                        </p>
                        <p>
                            {!! __('Operating under the mandate of the <strong>Land Settlement Ordinance No. 20 of 1931</strong> and the <strong>Registration of Title Act No. 21 of 1998 (Bimsaviya)</strong>, the Department works continuously through its head office in Battaramulla and 18 regional title investigation offices across the island to ensure seamless land governance and public title security.') !!}
                        </p>
                    </div>
                </div>
            </section>


            {{-- Vision & Mission Highlight Section --}}
            <section class="about-hero-cards">
                <div class="about-card-grid">

                    {{-- Vision Card --}}
                    <div class="about-feature-card vision-card reveal-left">
                        <div class="feature-card-header">
                            <div class="feature-icon-badge gold">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </div>
                            <span class="feature-pill gold">{{ __('Our Vision') }}</span>
                        </div>
                        <blockquote class="feature-quote">{{ $vm::text('vision') }}</blockquote>
                        @if(filled($vm::text('vision_text')))
                            <p class="feature-card-desc whitespace-pre-line">{{ $vm::text('vision_text') }}</p>
                        @endif
                        <div class="card-footer-tag">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ __('National Strategic Priority') }}
                        </div>
                    </div>

                    {{-- Mission Card --}}
                    <div class="about-feature-card mission-card reveal-right">
                        <div class="feature-card-header">
                            <div class="feature-icon-badge green">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <span class="feature-pill green">{{ __('Our Mission') }}</span>
                        </div>
                        <p class="feature-body-lead whitespace-pre-line">{{ $vm::text('mission') }}</p>
                        @if($points = $vm::missionPoints())
                            <div class="mission-checklist">
                                @foreach($points as $point)
                                    <div class="checklist-item">
                                        <span class="check-dot"></span>
                                        <span>{{ $point }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>
            </section>

            {{-- Our Values – Admin → Vision, Mission & Values (shown once a value has been added) --}}
            @if($values->isNotEmpty())
                {{-- Same card format as Vision and Mission (full width below them) --}}
                <section class="mb-16" aria-labelledby="values-title">
                    <div class="about-feature-card values-card reveal">
                        <div class="feature-card-header">
                            <div class="feature-icon-badge olive">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            </div>
                            <h2 id="values-title" class="feature-pill olive">{{ __('Our Values') }}</h2>
                        </div>

                        <ul class="grid gap-x-8 gap-y-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($values as $value)
                                <li class="flex items-start gap-3">
                                    <span class="feature-icon-badge olive shrink-0" style="width:40px;height:40px;">
                                        <x-icon :name="$value->icon_name" class="h-5 w-5" />
                                    </span>
                                    <div class="min-w-0">
                                        <h3 class="text-lg font-bold leading-snug text-ink">{{ $value->textIn('title') }}</h3>
                                        @if(filled($value->textIn('description')))
                                            <p class="feature-card-desc mt-1" style="margin-bottom:0;">{{ $value->textIn('description') }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endif

            {{-- Overview Narrative / Department Story --}}
            {{-- <section class="about-narrative-section reveal">
                <div class="narrative-box">
                    <div class="narrative-header">
                        <span class="section-label">{{ __('Department Background') }}</span>
                        <h2 class="section-title">{{ __('Safeguarding Land Ownership Since 1931') }}</h2>
                    </div>
                    <div class="narrative-body">
                        <p>
                            {!! __('The <strong>Department of Land Title Settlement</strong> is the principal government institution tasked with defining, investigating, and confirming ownership rights across all state and private lands in the Democratic Socialist Republic of Sri Lanka.') !!}
                        </p>
                        <p>
                            {!! __('Operating under the mandate of the <strong>Land Settlement Ordinance No. 20 of 1931</strong> and the <strong>Registration of Title Act No. 21 of 1998 (Bimsaviya)</strong>, the Department works continuously through its head office in Battaramulla and 18 regional title investigation offices across the island to ensure seamless land governance and public title security.') !!}
                        </p>
                    </div>
                </div>
            </section> --}}

            {{-- Key Legislative Framework --}}
            <section class="acts-callout-section reveal">
                <div class="acts-callout-box">
                    <div class="acts-callout-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div class="acts-callout-text">
                        <h3>{{ __('Key Legislative Framework') }}</h3>
                        <p>
                            {!! __('All functions and powers executed by the Department of Land Title Settlement are codified under the <strong>Land Settlement Ordinance No. 20 of 1931</strong> and the <strong>Registration of Title Act No. 21 of 1998</strong>.') !!}
                        </p>
                    </div>
                    <a href="{{ route('about.aims') }}" class="btn btn-outline" style="border-color:rgba(255,255,255,0.4);color:white;white-space:nowrap;">
                        {{ __('Our Aims & Objectives') }}
                    </a>
                </div>
            </section>

        </div>
    </div>

@endsection
