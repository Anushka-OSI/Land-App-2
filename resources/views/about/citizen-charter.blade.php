@extends('layouts.app')

@section('title', __('Citizen Charter | About Us | Department of Land Title Settlement'))

@section('content')

    @include('partials.page-banner', [
        'title' => __('Citizen Charter'),
        'subtitle' => __('Our service standards and commitments to citizens'),
        'parent' => __('About Us'),
        'parentUrl' => route('about'),
    ])

    <section class="section bg-page">
        <div class="shell">
            @if($fileUrl)
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <p class="text-sm font-semibold text-muted">{{ __('Citizen Charter') }}</p>
                    <a href="{{ $fileUrl }}" target="_blank" rel="noopener"
                        class="inline-flex min-h-touch items-center gap-1 text-sm font-semibold text-primary hover:text-primary-dark">
                        {{ __('Open in new tab') }}<x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
                <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
                    <iframe src="{{ $fileUrl }}#view=FitH" title="{{ __('Citizen Charter') }}" class="w-full" style="height: calc(100vh - 8rem); min-height: 900px;" loading="lazy"></iframe>
                </div>
            @else
                <div class="card p-8 text-center">
                    <p class="text-muted">{{ __('The Citizen Charter will be available soon.') }}</p>
                </div>
            @endif
        </div>
    </section>

@endsection
