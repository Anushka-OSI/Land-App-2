@extends('layouts.admin')

@section('title', 'Edit Vision & Mission')

@section('content')

    <a href="{{ route('admin.values.index') }}" class="back-link">&larr; Back to Vision, Mission &amp; Values</a>

    @error('languages')
        <div class="alert alert-error" role="alert">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('admin.values.vision-mission.update') }}" class="panel form-panel" novalidate>
        @csrf
        @method('PUT')

        <p class="page-help">Shown in the <strong>Our Vision</strong> and <strong>Our Mission</strong> cards on
            <strong>About Us → Overview</strong>. The boxes start with the wording currently on the website.</p>

        @foreach(\App\Support\Languages::ALL as $lang => $info)
            @php $languageName = $info['native'] === $info['label'] ? $info['label'] : "{$info['label']} ({$info['native']})"; @endphp
            <fieldset class="form-group faq-translation">
                <legend>{{ $languageName }} <span class="hint">(required)</span></legend>

                <div class="form-group">
                    <label for="vision_{{ $lang }}">Vision in {{ $info['label'] }} <span class="hint">(short statement, shown large)</span></label>
                    <input type="text" id="vision_{{ $lang }}" name="vision_{{ $lang }}" lang="{{ $lang }}" maxlength="255"
                        value="{{ old("vision_{$lang}", $values["vision_{$lang}"]) }}"
                        class="form-input @error("vision_{$lang}") is-invalid @enderror">
                    @error("vision_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="vision_text_{{ $lang }}">Vision description in {{ $info['label'] }} <span class="hint">(optional)</span></label>
                    <textarea id="vision_text_{{ $lang }}" name="vision_text_{{ $lang }}" lang="{{ $lang }}" rows="3" maxlength="2000"
                        class="form-input @error("vision_text_{$lang}") is-invalid @enderror">{{ old("vision_text_{$lang}", $values["vision_text_{$lang}"]) }}</textarea>
                    @error("vision_text_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="mission_{{ $lang }}">Mission in {{ $info['label'] }}</label>
                    <textarea id="mission_{{ $lang }}" name="mission_{{ $lang }}" lang="{{ $lang }}" rows="4" maxlength="2000"
                        class="form-input @error("mission_{$lang}") is-invalid @enderror">{{ old("mission_{$lang}", $values["mission_{$lang}"]) }}</textarea>
                    @error("mission_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="mission_points_{{ $lang }}">Mission key points in {{ $info['label'] }} <span class="hint">(optional – one point per line)</span></label>
                    <textarea id="mission_points_{{ $lang }}" name="mission_points_{{ $lang }}" lang="{{ $lang }}" rows="4" maxlength="2000"
                        class="form-input @error("mission_points_{$lang}") is-invalid @enderror">{{ old("mission_points_{$lang}", $values["mission_points_{$lang}"]) }}</textarea>
                    @error("mission_points_{$lang}") <small class="form-error">{{ $message }}</small> @enderror
                </div>
            </fieldset>
        @endforeach

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Vision &amp; Mission</button>
            <a href="{{ route('admin.values.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>

@endsection
