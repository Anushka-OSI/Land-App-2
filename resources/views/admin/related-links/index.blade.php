@extends('layouts.admin')

@section('title', 'Related Organizations')

@section('content')

    <div class="toolbar">
        <p class="page-help" style="margin:0;">
            Shown in the website <strong>footer</strong> under “Related Government Organizations”, top to bottom by
            display order. Each link opens the organization’s website in a new tab.
        </p>
        <div class="toolbar-actions">
            <a href="{{ route('home') }}#footer" target="_blank" class="btn btn-light">View footer ↗</a>
            <a href="{{ route('admin.related-links.create') }}" class="btn btn-primary">+ Add Organization</a>
        </div>
    </div>

    <div class="panel table-panel">
        <table class="table">
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>Website</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($links as $item)
                    <tr>
                        <td>
                            <a href="{{ route('admin.related-links.edit', $item) }}" class="cell-title">{{ $item->name }}</a>
                            @include('admin.partials.simple-translation-badges', ['item' => $item, 'field' => 'name'])
                        </td>
                        <td><a href="{{ $item->url }}" target="_blank" rel="noopener">{{ $item->host() }} ↗</a></td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            <span class="badge {{ $item->is_published ? 'badge-replied' : 'badge-muted' }}">
                                {{ $item->is_published ? 'Shown' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="actions-col">
                            <a href="{{ route('admin.related-links.edit', $item) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.related-links.destroy', $item) }}" class="inline"
                                data-confirm="Delete &quot;{{ $item->name }}&quot;? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">No organizations yet. Add the first one with “+ Add Organization” – the
                            footer section appears once an organization is shown.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
