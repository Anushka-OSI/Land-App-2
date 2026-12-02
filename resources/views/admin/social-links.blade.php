@extends('layouts.admin')

@section('title', 'Social Media')

@section('content')

    <form method="POST" action="{{ route('admin.social-links.update') }}" class="panel form-panel" novalidate>
        @csrf
        @method('PUT')

        <p class="page-help">
            The icons in the website <strong>footer</strong>. All four icons are always shown; an icon becomes a link
            (opening in a new tab) once its address is entered here. Leave a box empty to keep that icon without a link.
        </p>

        @php
            $hints = [
                'facebook' => ['placeholder' => 'https://www.facebook.com/yourpage', 'help' => 'The address of the Facebook page.'],
                'whatsapp' => ['placeholder' => '077 123 4567  or  https://wa.me/94771234567', 'help' => 'A WhatsApp number (it is turned into a chat link) or a WhatsApp channel link.'],
                'instagram' => ['placeholder' => 'https://www.instagram.com/youraccount', 'help' => 'The address of the Instagram account.'],
                'twitter' => ['placeholder' => 'https://x.com/youraccount', 'help' => 'The address of the X (Twitter) account.'],
            ];
        @endphp

        @foreach(\App\Support\SocialLinks::NETWORKS as $network => $label)
            <div class="form-group">
                <label for="{{ $network }}" style="display:flex;align-items:center;gap:.5rem;">
                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">{!! \App\Support\SocialLinks::ICONS[$network] !!}</svg>
                    {{ $label }}
                </label>
                <input type="text" id="{{ $network }}" name="{{ $network }}" value="{{ old($network, $links[$network]) }}" maxlength="500"
                    inputmode="url" placeholder="{{ $hints[$network]['placeholder'] }}"
                    class="form-input @error($network) is-invalid @enderror">
                <small class="hint">{{ $hints[$network]['help'] }}
                    @if($links[$network])
                        <a href="{{ $links[$network] }}" target="_blank" rel="noopener">Test link ↗</a>
                    @endif
                </small>
                @error($network) <small class="form-error">{{ $message }}</small> @enderror
            </div>
        @endforeach

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Links</button>
            <a href="{{ route('home') }}#footer" target="_blank" class="btn btn-light">View footer ↗</a>
        </div>
    </form>

@endsection
