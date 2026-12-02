@extends('layouts.admin')

@section('title', 'Download Categories')

@section('content')

    <div class="toolbar">
        <p class="page-help" style="margin:0;">
            The category cards on the <strong>Downloads</strong> page, left to right and top to bottom by display order.
            Sub-categories (e.g. HR Management → Training Plans) show as headings inside their main category's list.
            A category is deleted only when it has no documents and no sub-categories.
        </p>
        <div class="toolbar-actions">
            <a href="{{ route('downloads') }}" target="_blank" class="btn btn-light">View page ↗</a>
            <a href="{{ route('admin.downloads.categories.create') }}" class="btn btn-primary">+ Add Category</a>
        </div>
    </div>

    <div class="panel table-panel">
        <table class="table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Documents</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $item)
                    @php $isSub = (bool) $item->parent_id; $locked = $item->downloads_count || $item->children_count; @endphp
                    <tr>
                        <td @if($isSub) style="padding-left:2.5rem;" @endif>
                            @if($isSub)<span class="cell-sub" style="display:inline;" aria-hidden="true">↳ </span>@endif
                            <a href="{{ route('admin.downloads.categories.edit', $item) }}" class="cell-title">{{ $item->title }}</a>
                            @if($isSub)
                                <div class="cell-sub">Sub-category of {{ $item->parent->title }}</div>
                            @endif
                            @if($item->subtitle)
                                <div class="cell-sub">{{ $item->subtitle }}</div>
                            @endif
                            @include('admin.partials.simple-translation-badges', ['item' => $item, 'field' => 'title'])
                        </td>
                        <td>
                            <a href="{{ route('admin.downloads.index', ['category' => $item->id]) }}">{{ $item->downloads_count }}</a>
                        </td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            <span class="badge {{ $item->is_published ? 'badge-replied' : 'badge-muted' }}">
                                {{ ! $item->is_published ? 'Hidden' : ($isSub && ! $item->parent->is_published ? 'Main category hidden' : ($item->downloads_count || $item->children_count ? 'Shown' : 'Shown – no documents yet')) }}
                            </span>
                        </td>
                        <td class="actions-col">
                            <a href="{{ route('admin.downloads.create', ['category' => $item->id]) }}" class="btn btn-light btn-sm">+ Document</a>
                            @unless($isSub)
                                <a href="{{ route('admin.downloads.categories.create', ['parent' => $item->id]) }}" class="btn btn-light btn-sm">+ Sub-category</a>
                            @endunless
                            <a href="{{ route('admin.downloads.categories.edit', $item) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.downloads.categories.destroy', $item) }}" class="inline"
                                data-confirm="Delete the category &quot;{{ $item->title }}&quot;?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" @disabled($locked)
                                    @if($locked) title="Move or delete its documents and sub-categories first" @endif>Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">No categories yet. Add the first one with “+ Add Category”.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
