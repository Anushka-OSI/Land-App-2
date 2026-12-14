@extends('layouts.admin')

@section('title', 'Citizen Charter')

@section('content')

    <div class="panel form-panel">
        <p class="page-help">Upload the Citizen Charter PDF. It will be shown on the public <strong>About Us &rarr; Citizen Charter</strong> page (full page).</p>

        @if($fileUrl)
            <div class="form-group" style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
                <a href="{{ $fileUrl }}" target="_blank" class="btn btn-light">View current PDF</a>
                <form method="POST" action="{{ route('admin.citizen-charter.destroy') }}" data-confirm="Remove the Citizen Charter PDF?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-light" style="color:#b91c1c;">Remove</button>
                </form>
            </div>
        @else
            <p style="color:#6b7280;margin-bottom:1rem;">No Citizen Charter PDF uploaded yet.</p>
        @endif

        <form method="POST" action="{{ route('admin.citizen-charter.update') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="file">Citizen Charter PDF <span class="hint">(PDF, max 10 MB)</span></label>
                <input type="file" id="file" name="file" accept="application/pdf,.pdf"
                    class="form-input @error('file') is-invalid @enderror" required>
                @error('file') <small class="form-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">{{ $fileUrl ? 'Replace PDF' : 'Upload PDF' }}</button>
            </div>
        </form>
    </div>

@endsection
