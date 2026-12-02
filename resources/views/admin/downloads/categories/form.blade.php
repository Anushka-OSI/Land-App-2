@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Category' : 'Add Category')

@section('content')

    <a href="{{ route('admin.downloads.categories.index') }}" class="back-link">&larr; Back to Categories</a>

    <form method="POST"
        action="{{ $item->exists ? route('admin.downloads.categories.update', $item) : route('admin.downloads.categories.store') }}"
        class="panel form-panel" novalidate>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        <div class="form-group form-narrow">
            <label for="parent_id">Place it under</label>
            <select id="parent_id" name="parent_id" class="form-input @error('parent_id') is-invalid @enderror"
                @disabled($item->exists && $item->children()->exists())>
                <option value="">— Nothing: a main category (its own card on the page) —</option>
                @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" @selected((int) old('parent_id', $item->parent_id) === $parent->id)>
                        Sub-category of: {{ $parent->title }}{{ $parent->is_published ? '' : ' (hidden)' }}</option>
                @endforeach
            </select>
            @if($item->exists && $item->children()->exists())
                <small class="hint">This category has sub-categories, so it stays a main category.</small>
            @else
                <small class="hint">A sub-category shows as a heading inside its main category's document list (e.g. HR Management → Training Plans).</small>
            @endif
            @error('parent_id') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="title">Category name <span class="hint">(English)</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $item->title) }}" maxlength="255"
                    placeholder="e.g. Circulars" class="form-input @error('title') is-invalid @enderror">
                @error('title') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="subtitle">Short description <span class="hint">(English, optional – one line under the name)</span></label>
                <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $item->subtitle) }}" maxlength="255"
                    placeholder="e.g. Forms for title registration" class="form-input @error('subtitle') is-invalid @enderror">
                @error('subtitle') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="icon">Icon</label>
                <select id="icon" name="icon" class="form-input @error('icon') is-invalid @enderror">
                    @foreach(\App\Models\DownloadCategory::ICONS as $name => $label)
                        <option value="{{ $name }}" @selected(old('icon', $item->icon) === $name)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('icon') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="color">Icon colour <span class="hint">(sub-categories use their main category's colour)</span></label>
                <select id="color" name="color" class="form-input @error('color') is-invalid @enderror">
                    @foreach(\App\Models\DownloadCategory::COLORS as $name => $label)
                        <option value="{{ $name }}" @selected(old('color', $item->color) === $name)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('color') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        {{-- Sinhala and Tamil versions --}}
        @foreach(['si' => 'Sinhala (සිංහල)', 'ta' => 'Tamil (தமிழ்)'] as $lang => $languageName)
            <fieldset class="form-group faq-translation">
                <legend>{{ $languageName }} <span class="hint">(required)</span></legend>
                <div class="form-row">
                    <div class="form-group">
                        <label for="title_{{ $lang }}">Category name in {{ $languageName }}</label>
                        <input type="text" id="title_{{ $lang }}" name="title_{{ $lang }}" lang="{{ $lang }}"
                            value="{{ old("title_{$lang}", $item->{"title_{$lang}"}) }}" maxlength="255"
                            class="form-input @error("title_{$lang}") is-invalid @enderror">
                        @error("title_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <label for="subtitle_{{ $lang }}">Short description in {{ $languageName }}</label>
                        <input type="text" id="subtitle_{{ $lang }}" name="subtitle_{{ $lang }}" lang="{{ $lang }}"
                            value="{{ old("subtitle_{$lang}", $item->{"subtitle_{$lang}"}) }}" maxlength="255"
                            class="form-input @error("subtitle_{$lang}") is-invalid @enderror">
                        @error("subtitle_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                    </div>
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
                <span><strong>Show on website</strong> – on the Downloads page (untick to hide the category and all its documents)</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Save Changes' : 'Add Category' }}</button>
            <a href="{{ route('admin.downloads.categories.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>

@endsection
