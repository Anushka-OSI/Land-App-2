@extends('layouts.app')

@section('title', __(':name | Downloads | Department of Land Title Settlement', ['name' => $category->textIn('title')]))

@section('content')

    @include('partials.page-banner', [
        'title' => $category->textIn('title'),
        'subtitle' => $category->textIn('subtitle') ?: __('Application forms, guidelines and other documents'),
        'parent' => __('Downloads'),
        'parentUrl' => route('downloads'),
    ])

    {{--
        One download category (Admin → Downloads): its own documents, then each sub-category under its own heading.
        Each document opens in the browser (PDF, images) and has its own Download button.
    --}}
    @php
        $total = $category->downloads->count() + $category->children->sum(fn ($sub) => $sub->downloads->count());
    @endphp

    <section class="section bg-page">
        <div class="shell"><div class="mx-auto max-w-4xl">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('downloads') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">
                    <x-icon name="arrow-right" class="h-4 w-4 rotate-180" />{{ __('All categories') }}
                </a>
                <p class="text-sm font-semibold text-muted">{{ trans_choice(':count document|:count documents', $total) }}</p>
            </div>

            @if($total === 0 && $category->children->isEmpty())
                <div class="card p-8 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-primary-tint text-primary">
                        <x-icon name="document-text" class="h-7 w-7" />
                    </span>
                    <p class="mt-4 text-muted">{{ __('No documents yet.') }}</p>
                </div>
            @endif

            {{-- The category's own documents --}}
            @if($category->downloads->isNotEmpty())
                <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
                    @foreach($category->downloads as $doc)
                        <li>@include('partials.download-row', ['doc' => $doc, 'showCategory' => false])</li>
                    @endforeach
                </ul>
            @endif

            {{-- Sub-categories --}}
            @foreach($category->children as $sub)
                <section class="mt-8 scroll-mt-28" id="dl-sub-{{ $sub->id }}" aria-labelledby="dl-sub-{{ $sub->id }}-title">
                    <h2 id="dl-sub-{{ $sub->id }}-title" class="mb-3 flex items-center gap-2 text-lg font-bold text-ink">
                        <x-icon :name="$sub->icon_name" class="h-5 w-5 text-primary" />
                        <span class="min-w-0 flex-1">{{ $sub->textIn('title') }}</span>
                        <span class="text-sm font-semibold text-muted">{{ trans_choice(':count document|:count documents', $sub->downloads->count()) }}</span>
                    </h2>
                    @if($sub->downloads->isEmpty())
                        <p class="rounded-2xl border border-line bg-white px-4 py-4 text-sm text-muted">{{ __('No documents yet.') }}</p>
                    @else
                        <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
                            @foreach($sub->downloads as $doc)
                                <li>@include('partials.download-row', ['doc' => $doc, 'showCategory' => false])</li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endforeach

            {{-- Other categories --}}
            @if($others->isNotEmpty())
                <h2 class="mb-3 mt-12 text-lg font-bold text-ink">{{ __('Other categories') }}</h2>
                <ul class="flex flex-wrap gap-2">
                    @foreach($others as $other)
                        <li>
                            <a href="{{ route('downloads.category', $other) }}"
                                class="inline-flex items-center gap-2 rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink shadow-soft transition hover:border-primary hover:text-primary">
                                <x-icon :name="$other->icon_name" class="h-4 w-4 text-primary" />{{ $other->textIn('title') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div></div>
    </section>

@endsection
