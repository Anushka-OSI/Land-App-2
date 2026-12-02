@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Organization' : 'Add Organization')

@section('content')

    <a href="{{ route('admin.related-links.index') }}" class="back-link">&larr; Back to Related Organizations</a>

    @error('languages')
        <div class="alert alert-error" role="alert">{{ $message }}</div>
    @enderror

    <form method="POST"
        action="{{ $item->exists ? route('admin.related-links.update', $item) : route('admin.related-links.store') }}"
        class="panel form-panel" novalidate>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group">
                <label for="name">Organization name <span class="hint">(English)</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="255"
                    placeholder="e.g. Survey Department of Sri Lanka" class="form-input @error('name') is-invalid @enderror">
                @error('name') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="url">Website address</label>
                <input type="url" id="url" name="url" value="{{ old('url', $item->url) }}" maxlength="500"
                    placeholder="https://www.survey.gov.lk" inputmode="url" class="form-input @error('url') is-invalid @enderror">
                @error('url') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        {{-- Sinhala and Tamil names --}}
        <fieldset class="form-group faq-translation">
            <legend>Sinhala and Tamil <span class="hint">(required)</span></legend>
            <div class="form-row">
                @foreach(['si' => 'Sinhala (සිංහල)', 'ta' => 'Tamil (தமிழ்)'] as $lang => $languageName)
                    <div class="form-group">
                        <label for="name_{{ $lang }}">Name in {{ $languageName }}</label>
                        <input type="text" id="name_{{ $lang }}" name="name_{{ $lang }}" lang="{{ $lang }}"
                            value="{{ old("name_{$lang}", $item->{"name_{$lang}"}) }}" maxlength="255"
                            class="form-input @error("name_{$lang}") is-invalid @enderror">
                        @error("name_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                    </div>
                @endforeach
            </div>
        </fieldset>

        <div class="form-group form-narrow">
            <label for="sort_order">Display order <span class="hint">(lower numbers show first)</span></label>
            <input type="number" id="sort_order" name="sort_order" min="0"
                value="{{ old('sort_order', $item->sort_order) }}"
                class="form-input @error('sort_order') is-invalid @enderror">
            @error('sort_order') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-checks">
            <label class="form-check">
                <input type="checkbox" name="is_published" value="1"
                    {{ old('is_published', $item->is_published) ? 'checked' : '' }}>
                <span><strong>Show on website</strong> – in the footer (untick to hide)</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Save Changes' : 'Add Organization' }}</button>
            <a href="{{ route('admin.related-links.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>

@endsection
