@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Document' : 'Add Document')

@section('content')

    <a href="{{ route('admin.downloads.index', ['category' => $item->download_category_id]) }}" class="back-link">&larr; Back to Downloads</a>

    <form method="POST" enctype="multipart/form-data"
        action="{{ $item->exists ? route('admin.downloads.update', $item) : route('admin.downloads.store') }}"
        class="panel form-panel" novalidate>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group">
                <label for="download_category_id">Category</label>
                <select id="download_category_id" name="download_category_id" class="form-input @error('download_category_id') is-invalid @enderror">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('download_category_id', $item->download_category_id) === $category->id)>
                            {{ $category->path(true) }}{{ $category->is_published ? '' : ' (hidden)' }}</option>
                    @endforeach
                </select>
                @error('download_category_id') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="language">Document language</label>
                <select id="language" name="language" class="form-input @error('language') is-invalid @enderror">
                    <option value="">All languages / not language-specific</option>
                    @foreach(\App\Support\Languages::ALL as $code => $info)
                        <option value="{{ $code }}" @selected(old('language', $item->language) === $code)>{{ $info['label'] }}</option>
                    @endforeach
                </select>
                @error('language') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="title">Document name <span class="hint">(English – shown in the list and used for searching)</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $item->title) }}" maxlength="255"
                placeholder="e.g. Application for a Certificate of Title" class="form-input @error('title') is-invalid @enderror">
            @error('title') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        {{-- Language files --}}
        <fieldset class="form-group faq-translation">
            <legend>Document files <span class="hint">(all three required when adding; choose a file to replace it, up to 20 MB each)</span></legend>
            @foreach(['en' => ['English', ''], 'si' => ['Sinhala', '_si'], 'ta' => ['Tamil', '_ta']] as $lang => [$label, $suffix])
                @php $path = $lang === 'en' ? $item->path : $item->{"path_{$lang}"}; $original = $lang === 'en' ? $item->original_name : $item->{"original_name_{$lang}"}; @endphp
                <div class="form-group">
                    <label for="file{{ $suffix }}">{{ $label }} file</label>
                    @if($path)
                        <p style="margin:0 0 .5rem;">Current file: <a href="{{ $item->languageFileUrl($lang) }}" target="_blank">{{ $original }}</a></p>
                    @endif
                    <input type="file" id="file{{ $suffix }}" name="file{{ $suffix }}" accept="{{ collect(array_keys(\App\Models\Download::TYPES))->map(fn ($e) => '.' . $e)->implode(',') }}"
                        class="form-input @error("file{$suffix}") is-invalid @enderror">
                    @error("file{$suffix}") <small class="form-error">{{ $message }}</small> @enderror
                </div>
            @endforeach
        </fieldset>

        {{-- Sinhala and Tamil names – required, content is added in all 3 languages --}}
        <fieldset class="form-group faq-translation">
            <legend>Sinhala and Tamil names <span class="hint">(required)</span></legend>
            <div class="form-row">
                @foreach(['si' => 'Sinhala (සිංහල)', 'ta' => 'Tamil (தமிழ்)'] as $lang => $languageName)
                    <div class="form-group">
                        <label for="title_{{ $lang }}">Document name in {{ $languageName }}</label>
                        <input type="text" id="title_{{ $lang }}" name="title_{{ $lang }}" lang="{{ $lang }}"
                            value="{{ old("title_{$lang}", $item->{"title_{$lang}"}) }}" maxlength="255"
                            class="form-input @error("title_{$lang}") is-invalid @enderror">
                        @error("title_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                    </div>
                @endforeach
            </div>
        </fieldset>

        <div class="form-group form-narrow">
            <label for="sort_order">Display order <span class="hint">(lower numbers show first in the category)</span></label>
            <input type="number" id="sort_order" name="sort_order" min="0"
                value="{{ old('sort_order', $item->sort_order) }}"
                class="form-input @error('sort_order') is-invalid @enderror">
            @error('sort_order') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-checks">
            <label class="form-check">
                <input type="checkbox" name="is_published" value="1"
                    {{ old('is_published', $item->is_published) ? 'checked' : '' }}>
                <span><strong>Show on website</strong> – on the Downloads page (untick to hide)</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Save Changes' : 'Add Document' }}</button>
            <a href="{{ route('admin.downloads.index', ['category' => $item->download_category_id]) }}" class="btn btn-light">Cancel</a>
        </div>
    </form>

@endsection
