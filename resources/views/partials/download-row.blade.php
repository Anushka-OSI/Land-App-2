{{--
    One document on the Downloads page: name (opens the file), type / size / language, and a Download button.
    @include('partials.download-row', ['doc' => $download, 'showCategory' => true])
--}}
@php $opens = $doc->canView(); @endphp
<div class="flex items-center gap-3 px-4 py-3 transition-colors hover:bg-primary-tint/60">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-tint text-primary" aria-hidden="true">
        <x-icon name="document-text" class="h-5 w-5" />
    </span>
    <span class="min-w-0 flex-1">
        <a href="{{ $doc->url() }}" @if($opens) target="_blank" rel="noopener" @endif
            class="block font-semibold leading-snug text-ink hover:text-primary hover:underline"
            @if($doc->language) lang="{{ $doc->language }}" @endif>
            {{ $doc->textIn('title') }}@if($opens)<span class="sr-only"> {{ __('(opens in a new tab)') }}</span>@endif
        </a>
        <span class="mt-0.5 flex flex-wrap items-center gap-x-2 text-sm text-muted">
            <span class="font-semibold">{{ $doc->typeLabel() }}</span>
            <span aria-hidden="true">·</span><span>{{ $doc->sizeLabel() }}</span>
            @if($doc->languageLabel())
                <span aria-hidden="true">·</span><span lang="{{ $doc->language }}">{{ $doc->languageLabel() }}</span>
            @endif
            @if($showCategory && $doc->category)
                <span aria-hidden="true">·</span><span>{{ $doc->category->path() }}</span>
            @endif
        </span>
    </span>
    {{-- Download button: icon only on narrow phones, icon + "Download" from sm --}}
    <a href="{{ $doc->url(true) }}" download
        class="inline-flex h-11 min-w-touch shrink-0 items-center justify-center gap-2 rounded-full bg-primary px-3 text-sm font-semibold text-white shadow-soft transition hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-accent sm:px-4"
        aria-label="{{ __('Download') }}: {{ $doc->textIn('title') }}">
        <x-icon name="download" class="h-5 w-5" />
        <span class="hidden sm:inline" aria-hidden="true">{{ __('Download') }}</span>
    </a>
</div>
