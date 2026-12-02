@extends('layouts.admin')

@section('title', 'Vision, Mission & Values')

@section('content')

    <div class="toolbar">
        <p class="page-help" style="margin:0;">
            Shown on <strong>About Us → Overview</strong>: the Vision and Mission cards, then <strong>Our Values</strong>
            (left to right by display order).
        </p>
        <div class="toolbar-actions">
            <a href="{{ route('about.overview') }}" target="_blank" class="btn btn-light">View page ↗</a>
            <a href="{{ route('admin.values.create') }}" class="btn btn-primary">+ Add Value</a>
        </div>
    </div>

    {{-- Vision & Mission --}}
    <div class="panel details-panel">
        <div class="details-panel-head">
            <h3 class="panel-subtitle">Vision &amp; Mission</h3>
            <a href="{{ route('admin.values.vision-mission.edit') }}" class="btn btn-light btn-sm">Edit vision &amp; mission</a>
        </div>
        <dl class="message-meta">
            <div><dt>Vision</dt><dd>{{ \App\Support\VisionMission::text('vision', 'en') }}</dd></div>
            <div><dt>Mission</dt><dd>{{ \Illuminate\Support\Str::limit(\App\Support\VisionMission::text('mission', 'en'), 160) }}</dd></div>
        </dl>
    </div>

    {{-- Values --}}
    <div class="panel table-panel">
        <table class="table">
            <thead>
                <tr>
                    <th>Value</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($values as $item)
                    <tr>
                        <td>
                            <a href="{{ route('admin.values.edit', $item) }}" class="cell-title">{{ $item->title }}</a>
                            @if($item->description)
                                <div class="cell-sub">{{ \Illuminate\Support\Str::limit($item->description, 100) }}</div>
                            @endif
                            @include('admin.partials.simple-translation-badges', ['item' => $item, 'field' => 'title'])
                        </td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            <span class="badge {{ $item->is_published ? 'badge-replied' : 'badge-muted' }}">
                                {{ $item->is_published ? 'Shown' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="actions-col">
                            <a href="{{ route('admin.values.edit', $item) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.values.destroy', $item) }}" class="inline"
                                data-confirm="Delete &quot;{{ $item->title }}&quot;? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">No values yet. Add the first one with “+ Add Value” – the
                            “Our Values” section appears on the Overview page once a value is shown.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
