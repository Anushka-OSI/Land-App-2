@extends('layouts.admin')

@section('title', 'Downloads')

@section('content')

    <div class="toolbar">
        <form method="GET" class="filters">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search document names" class="form-input">
            <select name="category" class="form-input" onchange="this.form.submit()" aria-label="Category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) request('category') === $category->id)>{{ $category->parent_id ? '— ' : '' }}{{ $category->title }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light">Filter</button>
        </form>
        <div class="toolbar-actions">
            <a href="{{ route('downloads') }}" target="_blank" class="btn btn-light">View page ↗</a>
            <a href="{{ route('admin.downloads.create', array_filter(['category' => request('category')])) }}" class="btn btn-primary">+ Add Document</a>
        </div>
    </div>

    <p class="page-help">Documents on the <strong>Downloads</strong> page. Visitors see each category as a card; pointing at
        (or tapping) a card lists its documents. Every shown category is displayed, also before it has documents.</p>

    <div class="panel table-panel">
        <table class="table">
            <thead>
                <tr>
                    <th>Document</th>
                    <th>Category</th>
                    <th>File</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($downloads as $item)
                    <tr>
                        <td>
                            <a href="{{ route('admin.downloads.edit', $item) }}" class="cell-title">{{ $item->title }}</a>
                            @include('admin.partials.simple-translation-badges', ['item' => $item, 'field' => 'title'])
                        </td>
                        <td>{{ $item->category?->path(true) }}</td>
                        <td>
                            <a href="{{ $item->url() }}" target="_blank">{{ $item->typeLabel() }}</a>
                            <div class="cell-sub">{{ $item->sizeLabel() }}{{ $item->language ? ' · ' . \App\Support\Languages::ALL[$item->language]['label'] : '' }}</div>
                        </td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            @php $shown = $item->isVisible(); @endphp
                            <span class="badge {{ $shown ? 'badge-replied' : 'badge-muted' }}">
                                {{ $shown ? 'Shown' : ($item->is_published ? 'Category hidden' : 'Hidden') }}
                            </span>
                        </td>
                        <td class="actions-col">
                            <a href="{{ route('admin.downloads.edit', $item) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.downloads.destroy', $item) }}" class="inline"
                                data-confirm="Delete &quot;{{ $item->title }}&quot; and its file? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            @if($categories->isEmpty())
                                No categories yet. Start with <a href="{{ route('admin.downloads.categories.create') }}">+ Add Category</a>.
                            @elseif(request()->hasAny(['q', 'category']))
                                No documents match this filter.
                            @else
                                No documents yet. Add the first one with “+ Add Document”.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $downloads->links('pagination::default') }}

@endsection
