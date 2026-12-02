@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Minister' : 'Add Minister')

@section('content')

    <a href="{{ route('admin.ministers.index') }}" class="back-link">&larr; Back to Ministers</a>

    @error('languages')
        <div class="alert alert-error" role="alert">{{ $message }}</div>
    @enderror

    <form method="POST" enctype="multipart/form-data"
        action="{{ $item->exists ? route('admin.ministers.update', $item) : route('admin.ministers.store') }}"
        class="panel form-panel" novalidate>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group">
                <label for="name">Name <span class="hint">(English)</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="255"
                    placeholder="e.g. Hon. A. B. Perera" class="form-input @error('name') is-invalid @enderror">
                @error('name') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="designation">Post <span class="hint">(English)</span></label>
                <input type="text" id="designation" name="designation" value="{{ old('designation', $item->designation) }}" maxlength="255"
                    placeholder="e.g. Minister of Lands" class="form-input @error('designation') is-invalid @enderror">
                @error('designation') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        {{-- Photo --}}
        <div class="form-group">
            <label for="photo">Photo <span class="hint">(JPG, PNG or WEBP, up to 5 MB – a square portrait looks best)</span></label>
            @if($item->photo_url)
                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:.75rem;">
                    <img src="{{ $item->photo_url }}" alt="Current photo" width="72" height="72"
                        style="width:72px;height:72px;border-radius:50%;object-fit:cover;">
                    <label class="form-check" style="margin:0;">
                        <input type="checkbox" name="remove_photo" value="1" @checked(old('remove_photo'))>
                        <span>Remove this photo</span>
                    </label>
                </div>
            @endif
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
                class="form-input @error('photo') is-invalid @enderror">
            @error('photo') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        {{-- Sinhala and Tamil versions – required, content is added in all 3 languages --}}
        @foreach(['si' => 'Sinhala (සිංහල)', 'ta' => 'Tamil (தமிழ்)'] as $lang => $languageName)
            <fieldset class="form-group faq-translation">
                <legend>{{ $languageName }} <span class="hint">(required)</span></legend>
                <div class="form-row">
                    <div class="form-group">
                        <label for="name_{{ $lang }}">Name in {{ $languageName }}</label>
                        <input type="text" id="name_{{ $lang }}" name="name_{{ $lang }}" lang="{{ $lang }}"
                            value="{{ old("name_{$lang}", $item->{"name_{$lang}"}) }}" maxlength="255"
                            class="form-input @error("name_{$lang}") is-invalid @enderror">
                        @error("name_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <label for="designation_{{ $lang }}">Post in {{ $languageName }}</label>
                        <input type="text" id="designation_{{ $lang }}" name="designation_{{ $lang }}" lang="{{ $lang }}"
                            value="{{ old("designation_{$lang}", $item->{"designation_{$lang}"}) }}" maxlength="255"
                            class="form-input @error("designation_{$lang}") is-invalid @enderror">
                        @error("designation_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </fieldset>
        @endforeach

        <div class="form-group form-narrow">
            <label for="sort_order">Display order <span class="hint">(lower numbers show first – top of the list)</span></label>
            <input type="number" id="sort_order" name="sort_order" min="0"
                value="{{ old('sort_order', $item->sort_order) }}"
                class="form-input @error('sort_order') is-invalid @enderror">
            @error('sort_order') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-checks">
            <label class="form-check">
                <input type="checkbox" name="is_published" value="1"
                    {{ old('is_published', $item->is_published) ? 'checked' : '' }}>
                <span><strong>Show on website</strong> – in “Our Ministers” on the homepage (untick to hide)</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Save Changes' : 'Add Minister' }}</button>
            <a href="{{ route('admin.ministers.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>

@endsection
