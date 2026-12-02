@extends('layouts.admin')

@php $regional = $level === 'regional'; @endphp

@section('title', $regional ? 'RTI Officers – Regional Offices' : 'RTI Officers – Head Office')

@section('content')

    <div class="toolbar">
        <form method="GET" class="filters">
            <input type="hidden" name="level" value="{{ $level }}">
            @if($regional)
                <select name="office" class="form-input" onchange="this.form.submit()" aria-label="Regional office">
                    <option value="">All regional offices</option>
                    @foreach($offices as $office)
                        <option value="{{ $office->id }}" @selected((int) request('office') === $office->id)>{{ $office->name }}</option>
                    @endforeach
                </select>
            @endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, designation, email" class="form-input">
            <button type="submit" class="btn btn-light">Search</button>
        </form>
        <div class="toolbar-actions">
            <a href="{{ route('rti') }}#{{ $regional ? 'rti-regional-offices' : 'rti-head-office' }}" target="_blank" class="btn btn-light">View table ↗</a>
            <a href="{{ route('admin.rti-officers.create', ['level' => $level]) }}" class="btn btn-primary">+ Add Officer</a>
        </div>
    </div>

    <p class="page-help">
        The <strong>{{ $regional ? 'Regional Offices' : 'Head Office' }}</strong> table on the website's
        <strong>Right to Information</strong> page, top to bottom by display order.
        @if($regional) Each officer is linked to a regional office branch. @endif
    </p>

    <div class="panel table-panel">
        <table class="table">
            <thead>
                <tr>
                    <th>Officer</th>
                    <th>RTI officer type</th>
                    @if($regional)<th>Office</th>@endif
                    <th>District / Province</th>
                    <th>Contact</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($officers as $item)
                    <tr>
                        <td>
                            <a href="{{ route('admin.rti-officers.edit', $item) }}" class="cell-title">{{ $item->full_name }}</a>
                            <div class="cell-sub">{{ $item->designation }}</div>
                        </td>
                        <td>{{ $item->type_label }}</td>
                        @if($regional)<td>{{ $item->regionalOffice?->name ?? '—' }}</td>@endif
                        <td>
                            {{ $item->district ?: '—' }}
                            @if($item->province_label)<div class="cell-sub">{{ $item->province_label }}</div>@endif
                        </td>
                        <td class="nowrap">
                            {{ $item->telephone ?: $item->mobile ?: '—' }}
                            @if($item->email)<div class="cell-sub">{{ $item->email }}</div>@endif
                        </td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            <span class="badge {{ $item->is_published ? 'badge-replied' : 'badge-muted' }}">
                                {{ $item->is_published ? 'Shown' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="actions-col">
                            <a href="{{ route('admin.rti-officers.edit', $item) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.rti-officers.destroy', $item) }}" class="inline"
                                data-confirm="Delete &quot;{{ $item->full_name }}&quot;? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $regional ? 8 : 7 }}" class="empty">
                            @if(request()->hasAny(['q', 'office']))
                                No officers match this search.
                            @else
                                No {{ $regional ? 'regional office' : 'Head Office' }} RTI officers yet. Add the first one with “+ Add Officer”.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
