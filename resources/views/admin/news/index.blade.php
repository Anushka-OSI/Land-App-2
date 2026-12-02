@extends('layouts.admin')

@section('title', 'News & Announcements')

@section('content')

    <div class="toolbar">
        <form method="GET" class="filters">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search titles" class="form-input">
            @include('admin.partials.language-filter')
            <select name="category" class="form-input" onchange="this.form.submit()" aria-label="Type">
                <option value="">All types</option>
                @foreach(\App\Models\News::CATEGORIES as $value => $label)
                    <option value="{{ $value }}" @selected(request('category') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light">Filter</button>
        </form>
        <div class="filters">
            <a href="{{ route('admin.news.create') }}" class="btn btn-primary">+ Add News</a>
            <a href="{{ route('admin.news.create', ['category' => 'announcement']) }}" class="btn btn-primary">+ Add Announcement</a>
        </div>
    </div>

    <div class="panel table-panel">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Languages</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($news as $item)
                    <tr>
                        <td lang="{{ $item->displayLanguage() }}">
                            <a href="{{ route('admin.news.show', $item) }}" class="cell-title">{{ $item->title }}</a>
                            <div class="cell-sub">{{ \Illuminate\Support\Str::limit($item->excerpt, 90) }}</div>
                            @if($item->documents_count)
                                <div class="cell-sub">📎 {{ $item->documents_count }} {{ \Illuminate\Support\Str::plural('document', $item->documents_count) }}</div>
                            @endif
                        </td>
                        <td class="nowrap">
                            <span class="badge {{ $item->isAnnouncement() ? 'badge-new' : 'badge-type' }}">{{ \App\Models\News::CATEGORIES[$item->category] ?? $item->category }}</span>
                        </td>
                        <td class="nowrap">@include('admin.partials.language-badges', ['item' => $item])</td>
                        <td class="nowrap">{{ $item->published_at->format('M j, Y') }}</td>
                        <td>
                            <span class="badge {{ $item->is_published ? 'badge-replied' : 'badge-muted' }}">
                                {{ $item->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="actions-col">
                            <a href="{{ route('admin.news.show', $item) }}" class="btn btn-light btn-sm">View</a>
                            <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.news.destroy', $item) }}" class="inline"
                                data-confirm="Delete &quot;{{ $item->title }}&quot;? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">No news or announcements found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $news->links('pagination::default') }}

@endsection
