@extends('layouts.admin')

@section('title', ($item->exists ? 'Edit ' : 'Add ') . (\App\Models\News::CATEGORIES[$item->category] ?? 'News'))

@section('content')

    <a href="{{ route('admin.news.index') }}" class="back-link">&larr; Back to News &amp; Announcements</a>

    @if(request()->boolean('upload_too_large'))
        <div class="alert alert-error" role="alert">
            The documents were too large to upload in one save (the server accepts up to
            {{ number_format(\App\Models\Event::serverUploadLimit() / 1024 / 1024) }} MB at a time), so nothing was saved.
            Please save with fewer documents, then edit the item to add the rest.
        </div>
    @endif

    <form method="POST" action="{{ $item->exists ? route('admin.news.update', $item) : route('admin.news.store') }}"
        enctype="multipart/form-data" class="panel form-panel" novalidate>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        {{-- News or Announcement. Announcements are important notices (e.g. Section 13 public inquiries):
             they get their own tab on the Media Centre page and the latest 5 appear on the homepage. --}}
        <fieldset class="form-group">
            <legend class="form-legend">Type</legend>
            <div class="form-checks">
                @foreach(\App\Models\News::CATEGORIES as $value => $label)
                    <label class="form-check">
                        <input type="radio" name="category" value="{{ $value }}" @checked(old('category', $item->category) === $value)>
                        <span>
                            <strong>{{ $label }}</strong> –
                            {{ $value === 'announcement'
                                ? 'an important notice (e.g. Section 13 public inquiries). The latest 5 are shown at the top of the homepage.'
                                : 'a regular news item.' }}
                        </span>
                    </label>
                @endforeach
            </div>
            @error('category') <small class="form-error">{{ $message }}</small> @enderror
        </fieldset>

        <div class="form-group form-narrow">
            <label for="published_at">Date</label>
            <input type="date" id="published_at" name="published_at"
                value="{{ old('published_at', $item->published_at?->format('Y-m-d')) }}"
                class="form-input @error('published_at') is-invalid @enderror">
            @error('published_at') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        @include('admin.partials.translation-tabs', ['item' => $item])

        {{-- Documents for visitors to view / download (PDF, Word, Excel …) --}}
        @include('admin.news.partials.documents', ['item' => $item])

        @include('admin.partials.publish-options', ['item' => $item])

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Save Changes' : 'Create' }}</button>
            <a href="{{ $item->exists ? route('admin.news.show', $item) : route('admin.news.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>

@endsection
