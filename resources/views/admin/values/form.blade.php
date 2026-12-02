@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Value' : 'Add Value')

@section('content')

    <a href="{{ route('admin.values.index') }}" class="back-link">&larr; Back to Vision, Mission &amp; Values</a>

    @error('languages')
        <div class="alert alert-error" role="alert">{{ $message }}</div>
    @enderror

    <form method="POST"
        action="{{ $item->exists ? route('admin.values.update', $item) : route('admin.values.store') }}"
        class="panel form-panel" novalidate>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group">
                <label for="title">Value <span class="hint">(English)</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $item->title) }}" maxlength="255"
                    placeholder="e.g. Integrity" class="form-input @error('title') is-invalid @enderror">
                @error('title') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="icon">Icon</label>
                <select id="icon" name="icon" class="form-input @error('icon') is-invalid @enderror">
                    @foreach(\App\Models\CoreValue::ICONS as $name => $label)
                        <option value="{{ $name }}" @selected(old('icon', $item->icon) === $name)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('icon') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="description">Short description <span class="hint">(English, optional – if added, add it in all 3 languages)</span></label>
            <textarea id="description" name="description" rows="3" maxlength="1000"
                placeholder="e.g. We act honestly and fairly in every title investigation and decision."
                class="form-input @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
            @error('description') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        {{-- Sinhala and Tamil versions – content is added in all 3 languages --}}
        @foreach(['si' => 'Sinhala (සිංහල)', 'ta' => 'Tamil (தமிழ்)'] as $lang => $languageName)
            <fieldset class="form-group faq-translation">
                <legend>{{ $languageName }} <span class="hint">(required)</span></legend>
                <div class="form-group">
                    <label for="title_{{ $lang }}">Value in {{ $languageName }}</label>
                    <input type="text" id="title_{{ $lang }}" name="title_{{ $lang }}" lang="{{ $lang }}"
                        value="{{ old("title_{$lang}", $item->{"title_{$lang}"}) }}" maxlength="255"
                        class="form-input @error("title_{$lang}") is-invalid @enderror">
                    @error("title_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label for="description_{{ $lang }}">Short description in {{ $languageName }}</label>
                    <textarea id="description_{{ $lang }}" name="description_{{ $lang }}" lang="{{ $lang }}" rows="3" maxlength="1000"
                        class="form-input @error("description_{$lang}") is-invalid @enderror">{{ old("description_{$lang}", $item->{"description_{$lang}"}) }}</textarea>
                    @error("description_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                </div>
            </fieldset>
        @endforeach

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
                <span><strong>Show on website</strong> – in “Our Values” on About Us → Overview (untick to hide)</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Save Changes' : 'Add Value' }}</button>
            <a href="{{ route('admin.values.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>

@endsection
