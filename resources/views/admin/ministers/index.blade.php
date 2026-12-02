@extends('layouts.admin')

@section('title', 'Ministers')

@section('content')

    <div class="toolbar">
        <p class="page-help" style="margin:0;">
            Shown in <strong>Our Ministers</strong> on the homepage, top to bottom by display order.
            Only the first {{ \App\Models\Minister::HOMEPAGE_LIMIT }} shown ministers appear.
        </p>
        <div class="toolbar-actions">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-light">View homepage ↗</a>
            <a href="{{ route('admin.ministers.create') }}" class="btn btn-primary">+ Add Minister</a>
        </div>
    </div>

    <div class="panel table-panel">
        <table class="table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name &amp; post</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php $shownCount = 0; @endphp
                @forelse($ministers as $item)
                    @php $onHomepage = $item->is_published && ++$shownCount <= \App\Models\Minister::HOMEPAGE_LIMIT; @endphp
                    <tr>
                        <td>
                            @if($item->photo_url)
                                <img src="{{ $item->photo_url }}" alt="" width="48" height="48"
                                    style="width:48px;height:48px;border-radius:50%;object-fit:cover;">
                            @else
                                <span style="display:inline-flex;width:48px;height:48px;border-radius:50%;align-items:center;justify-content:center;background:var(--gray-100);font-weight:700;color:var(--gray-600);">{{ $item->initials }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.ministers.edit', $item) }}" class="cell-title">{{ $item->name }}</a>
                            <div class="cell-sub">{{ $item->designation }}</div>
                            @include('admin.partials.simple-translation-badges', ['item' => $item, 'field' => 'name'])
                        </td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            <span class="badge {{ $onHomepage ? 'badge-replied' : 'badge-muted' }}">
                                {{ $onHomepage ? 'On homepage' : ($item->is_published ? 'Not in first ' . \App\Models\Minister::HOMEPAGE_LIMIT : 'Hidden') }}
                            </span>
                        </td>
                        <td class="actions-col">
                            <a href="{{ route('admin.ministers.edit', $item) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.ministers.destroy', $item) }}" class="inline"
                                data-confirm="Delete &quot;{{ $item->name }}&quot;? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">No ministers yet. Add the first one with “+ Add Minister”.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
