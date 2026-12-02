@extends('layouts.app')

@section('title', __('Media Centre | Department of Land Title Settlement | Sri Lanka'))

@section('content')

    {{-- Banner --}}
    @include('partials.page-banner', [
        'title' => __('Media Centre'),
        'subtitle' => __('News, announcements and events from the Department'),
        'showSubnav' => false
    ])

    <div style="background: var(--gray-50); padding-bottom: 2rem;">
        @include('partials.news-events', ['news' => $news, 'announcements' => $announcements, 'events' => $events, 'lang' => $lang])
    </div>

@endsection
