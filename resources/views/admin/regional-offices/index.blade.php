@extends('layouts.admin')

@section('title', 'Regional Offices')

@section('content')

    <div class="toolbar">
        <form method="GET" class="filters">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search offices, addresses, emails"
                class="form-input">
            <select name="province" class="form-input" onchange="this.form.submit()">
                <option value="">All provinces</option>
                @foreach(\App\Models\RegionalOffice::PROVINCES as $key => $label)
                    <option value="{{ $key }}" @selected(request('province') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light">Filter</button>
        </form>
        <div class="toolbar-actions">
            <a href="{{ route('contact.regional-office') }}" target="_blank" class="btn btn-light">View page ↗</a>
            <a href="{{ route('admin.regional-offices.create', array_filter(['province' => request('province')])) }}"
                class="btn btn-primary">+ Add Office</a>
        </div>
    </div>

    <p class="page-help">District offices listed on <strong>Contact Us → Regional Offices</strong>, grouped by province.
        Each office also appears in the office list of the Contact Us inquiry form.</p>

    {{-- Regional Commissioner photo shown at the top of the public Regional Offices page --}}
    <div class="panel" style="padding:1.25rem; margin-bottom:1.5rem;">
        <h2 style="margin:0 0 .25rem; font-size:1.05rem;">Regional Commissioner photo</h2>
        <p class="page-help" style="margin:0 0 1rem;">Shown as a small portrait at the top of
            <strong>Contact Us → Regional Offices</strong>.</p>

        <div style="display:flex; align-items:center; gap:1.25rem; flex-wrap:wrap;">
            @if($commissionerPhoto)
                <img src="{{ $commissionerPhoto }}" alt="Regional Commissioner" width="96" height="96"
                    style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 4px 12px rgba(0,0,0,.15);">
            @else
                <div style="width:96px;height:96px;border-radius:50%;display:flex;align-items:center;justify-content:center;text-align:center;background:#eef2f6;color:#64748b;font-size:.75rem;padding:.5rem;">
                    No photo yet
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data"
                action="{{ route('admin.regional-offices.commissioner-photo.update') }}"
                style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                @csrf
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-input">
                <button type="submit" class="btn btn-primary">Upload</button>
            </form>

            @if($commissionerPhoto)
                <form method="POST" action="{{ route('admin.regional-offices.commissioner-photo.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"
                        data-confirm="Remove the Regional Commissioner photo?">Remove</button>
                </form>
            @endif
        </div>

        @error('photo') <small class="form-error" style="display:block;margin-top:.5rem;">{{ $message }}</small> @enderror
        <p class="hint" style="margin:.5rem 0 0;">JPG, PNG or WEBP, up to 5 MB. A square portrait looks best.</p>
    </div>

    <div class="panel table-panel">
        <table class="table">
            <thead>
                <tr>
                    <th>Office</th>
                    <th>Province</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($offices as $item)
                    <tr>
                        <td>
                            <a href="{{ route('admin.regional-offices.edit', $item) }}" class="cell-title">{{ $item->name }}</a>
                            @if($item->address)
                                <div class="cell-sub">{{ $item->address }}</div>
                            @endif
                            @include('admin.partials.simple-translation-badges', ['item' => $item, 'field' => 'name'])
                        </td>
                        <td class="nowrap">{{ $item->province_label }}</td>
                        <td class="nowrap">{{ $item->phone ?: '—' }}</td>
                        <td>{{ $item->email ?: '—' }}</td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            <span class="badge {{ $item->is_published ? 'badge-replied' : 'badge-muted' }}">
                                {{ $item->is_published ? 'Shown' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="actions-col">
                            <a href="{{ route('admin.regional-offices.edit', $item) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.regional-offices.destroy', $item) }}" class="inline"
                                data-confirm="Delete &quot;{{ $item->name }}&quot;? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">No regional offices found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
