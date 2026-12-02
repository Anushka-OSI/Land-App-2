@extends('layouts.app')

@section('title', __('Downloads | Department of Land Title Settlement'))

@section('content')

    @include('partials.page-banner', [
        'title' => __('Downloads'),
        'subtitle' => __('Application forms, guidelines and other documents'),
    ])

    {{--
        Categories and documents: Admin → Downloads.
        - Search: filters every document as you type (script below). Without JavaScript the form
          sends ?q= and the server shows the same results.
        - Categories: each card opens the category's own page (downloads-category.blade.php),
          which lists its documents with a Download button next to each one.
    --}}
    @php
        // Same circle / hover colours as the homepage Popular Services tiles (full class names for Tailwind)
        $colors = [
            'teal' => ['circle' => 'bg-tile-teal', 'hover' => 'hover:border-tile-teal', 'arrow' => 'text-tile-teal'],
            'amber' => ['circle' => 'bg-tile-amber', 'hover' => 'hover:border-tile-amber', 'arrow' => 'text-tile-amber'],
            'terracotta' => ['circle' => 'bg-tile-terracotta', 'hover' => 'hover:border-tile-terracotta', 'arrow' => 'text-tile-terracotta'],
            'slate' => ['circle' => 'bg-tile-slate', 'hover' => 'hover:border-tile-slate', 'arrow' => 'text-tile-slate'],
            'plum' => ['circle' => 'bg-tile-plum', 'hover' => 'hover:border-tile-plum', 'arrow' => 'text-tile-plum'],
            'leaf' => ['circle' => 'bg-tile-leaf', 'hover' => 'hover:border-tile-leaf', 'arrow' => 'text-tile-leaf'],
        ];

        // Search words (all must match) – the script below uses the same rule
        $words = collect(preg_split('/\s+/u', mb_strtolower($query)))->filter()->values();
        $matches = fn ($doc) => $words->isNotEmpty() && $words->every(fn ($w) => str_contains($doc->searchText(), $w));
        $matchCount = $documents->filter($matches)->count();
    @endphp

    <section class="section bg-page">
        <div class="shell">
            @if($categories->isEmpty())
                <div class="card mx-auto max-w-xl p-8 text-center sm:p-10">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary-tint text-primary">
                        <x-icon name="download" class="h-8 w-8" />
                    </span>
                    <h2 class="mt-5 text-xl font-bold text-ink">{{ __('Downloads coming soon') }}</h2>
                    <p class="mt-2 text-muted">{{ __('Forms and documents will be available here shortly.') }}</p>
                    <a href="{{ route('contact.inquiry') }}" class="ui-btn-primary mt-6">
                        <x-icon name="chat" class="h-5 w-5" />{{ __('Ask us for a form') }}
                    </a>
                </div>
            @else
                {{-- 1. Search --}}
                <form method="GET" action="{{ route('downloads') }}" role="search" class="mx-auto max-w-3xl" id="dl-search-form">
                    <label for="dl-search" class="mb-2 block text-center text-lg font-bold text-ink">{{ __('Search documents') }}</label>
                    <div class="relative">
                        <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" />
                        <input type="search" id="dl-search" name="q" value="{{ $query }}" maxlength="100" autocomplete="off"
                            placeholder="{{ __('Type a word, e.g. application, gazette, circular') }}"
                            aria-controls="dl-results" aria-describedby="dl-results-status"
                            class="block min-h-touch w-full rounded-2xl border-2 border-line bg-white py-3.5 pl-12 pr-28 text-base text-ink shadow-soft placeholder:text-muted focus:border-primary focus:outline-none focus:ring-4 focus:ring-primary/20">
                        <button type="submit" class="ui-btn-primary absolute right-1.5 top-1/2 -translate-y-1/2 !min-h-0 !py-2 !px-4 text-sm">{{ __('Search') }}</button>
                    </div>
                </form>

                {{-- Search results (shown while there is a search word) --}}
                <div id="dl-results" class="mx-auto mt-6 max-w-3xl" @if($words->isEmpty()) hidden @endif>
                    <p id="dl-results-status" class="mb-3 text-sm font-semibold text-muted" role="status" aria-live="polite"
                        data-found="{{ __('Documents found: :count') }}"
                        data-none="{{ __('No documents match your search. Try another word, or browse the categories below.') }}">
                        @if($words->isNotEmpty())
                            {{ $matchCount ? __('Documents found: :count', ['count' => $matchCount]) : __('No documents match your search. Try another word, or browse the categories below.') }}
                        @endif
                    </p>
                    <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
                        @foreach($documents as $doc)
                            <li data-search="{{ $doc->searchText() }}" @unless($matches($doc)) hidden @endunless>
                                @include('partials.download-row', ['doc' => $doc, 'showCategory' => true])
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- 2. Categories --}}
                <h2 class="mb-5 mt-12 text-2xl font-bold leading-tight text-ink">{{ __('Browse by category') }}</h2>

                <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" id="dl-categories">
                    @foreach($categories as $category)
                        @php
                            $c = $colors[$category->color_name];
                            $total = $category->downloads->count() + $category->children->sum(fn ($sub) => $sub->downloads->count());
                        @endphp
                        <li class="group">
                            {{-- Opens the category's own page with its document list --}}
                            <a href="{{ route('downloads.category', $category) }}"
                                class="flex h-full w-full items-center gap-4 rounded-2xl border-2 border-line bg-white p-4 text-left shadow-soft transition duration-200 hover:-translate-y-0.5 hover:shadow-lift focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-accent motion-reduce:transition-none motion-reduce:hover:translate-y-0 {{ $c['hover'] }}">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full text-white {{ $c['circle'] }}">
                                    <x-icon :name="$category->icon_name" class="h-6 w-6" />
                                </span>
                                <span class="flex min-w-0 flex-1 flex-col">
                                    <span class="font-bold leading-snug text-ink">{{ $category->textIn('title') }}</span>
                                    @if(filled($category->textIn('subtitle')))
                                        <span class="mt-0.5 line-clamp-2 text-sm text-muted">{{ $category->textIn('subtitle') }}</span>
                                    @endif
                                    <span class="mt-0.5 text-sm font-semibold {{ $c['arrow'] }}">{{ trans_choice(':count document|:count documents', $total) }}</span>
                                </span>
                                <x-icon name="arrow-right" class="h-5 w-5 shrink-0 transition-transform group-hover:translate-x-1 motion-reduce:transition-none {{ $c['arrow'] }}" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

@endsection

@push('scripts')
<script>
(function () {
    // --- Search: show documents whose text contains every typed word ---
    var input = document.getElementById('dl-search');
    var results = document.getElementById('dl-results');
    if (input && results) {
        var items = results.querySelectorAll('li[data-search]');
        var status = document.getElementById('dl-results-status');
        var timer;
        var run = function () {
            var words = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
            var found = 0;
            items.forEach(function (li) {
                var text = li.getAttribute('data-search');
                var ok = words.length > 0 && words.every(function (w) { return text.indexOf(w) !== -1; });
                li.hidden = !ok;
                if (ok) found++;
            });
            results.hidden = words.length === 0;
            status.textContent = words.length === 0 ? '' : (found ? status.dataset.found.replace(':count', found) : status.dataset.none);
        };
        input.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(run, 120); });
        document.getElementById('dl-search-form').addEventListener('submit', function (e) { e.preventDefault(); run(); });
    }

})();
</script>
@endpush
