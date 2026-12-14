{{--
    One document on the Downloads page with a button for each available language file.
    @include('partials.download-row', ['doc' => $download, 'showCategory' => true])
--}}
@php $availableLanguages = collect(['en' => $doc->path, 'si' => $doc->path_si, 'ta' => $doc->path_ta])->filter()->keys(); @endphp
<div class="flex flex-wrap items-center gap-3 px-4 py-3 transition-colors hover:bg-primary-tint/60">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-tint text-primary" aria-hidden="true">
        <x-icon name="document-text" class="h-5 w-5" />
    </span>
    <span class="min-w-0 flex-1">
        <span class="block font-semibold leading-snug text-ink">{{ $doc->textIn('title') }}</span>
        <span class="mt-0.5 flex flex-wrap items-center gap-x-2 text-sm text-muted">
            <span>{{ __('Available in') }}: {{ $availableLanguages->map(fn ($lang) => \App\Support\Languages::native($lang))->implode(', ') }}</span>
            @if($showCategory && $doc->category)
                <span aria-hidden="true">·</span><span>{{ $doc->category->path() }}</span>
            @endif
        </span>
    </span>
    <div class="flex shrink-0 flex-wrap justify-end gap-1.5">
        @foreach(['si' => 'Sinhala', 'en' => 'English', 'ta' => 'Tamil'] as $lang => $label)
            @if($doc->filePathFor($lang))
                <a href="{{ $doc->languageFileUrl($lang) }}?save=1" download lang="{{ $lang }}"
                    class="inline-flex min-h-10 items-center justify-center gap-1 rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white shadow-soft transition hover:bg-primary-dark focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-accent"
                    aria-label="{{ $label }} {{ __('Download') }}: {{ $doc->textIn('title') }}">
                    <x-icon name="download" class="h-4 w-4" />{{ $label }}
                </a>
            @endif
        @endforeach
    </div>
</div>
