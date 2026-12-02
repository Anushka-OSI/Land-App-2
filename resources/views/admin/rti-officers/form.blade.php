@extends('layouts.admin')

@section('title', ($item->exists ? 'Edit RTI Officer' : 'Add RTI Officer') . ' – ' . ($item->office_level === 'regional' ? 'Regional Offices' : 'Head Office'))

@section('content')

    <a href="{{ route('admin.rti-officers.index', ['level' => $item->office_level]) }}" class="back-link">&larr; Back to RTI Officers</a>

    <form method="POST"
        action="{{ $item->exists ? route('admin.rti-officers.update', $item) : route('admin.rti-officers.store') }}"
        class="panel form-panel" novalidate>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        @php $level = old('office_level', $item->office_level); @endphp

        {{-- Which table on the website: Head Office or Regional Offices --}}
        <div class="form-row">
            <div class="form-group">
                <label for="office_level">Office</label>
                <select id="office_level" name="office_level" class="form-input @error('office_level') is-invalid @enderror">
                    @foreach(\App\Models\RtiOfficer::LEVELS as $key => $label)
                        <option value="{{ $key }}" @selected($level === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('office_level') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group" id="regional-office-field" @if($level !== 'regional') hidden @endif>
                <label for="regional_office_id">Regional office branch</label>
                <select id="regional_office_id" name="regional_office_id" class="form-input @error('regional_office_id') is-invalid @enderror">
                    <option value="">— Choose a branch —</option>
                    @foreach($offices->groupBy('province_label') as $province => $group)
                        <optgroup label="{{ $province }}">
                            @foreach($group as $office)
                                <option value="{{ $office->id }}" @selected((int) old('regional_office_id', $item->regional_office_id) === $office->id)>{{ $office->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @if($offices->isEmpty())
                    <small class="hint">No regional offices yet – add them in Offices → Add Regional Offices.</small>
                @endif
                @error('regional_office_id') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        {{-- Officer --}}
        <div class="form-row">
            <div class="form-group form-narrow">
                <label for="title">Title</label>
                <select id="title" name="title" class="form-input @error('title') is-invalid @enderror">
                    <option value="">—</option>
                    @foreach(\App\Models\RtiOfficer::TITLES as $title)
                        <option value="{{ $title }}" @selected(old('title', $item->title) === $title)>{{ $title }}</option>
                    @endforeach
                </select>
                @error('title') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="255"
                    placeholder="e.g. A. B. Perera" class="form-input @error('name') is-invalid @enderror">
                @error('name') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="designation">Designation</label>
                <input type="text" id="designation" name="designation" value="{{ old('designation', $item->designation) }}" maxlength="255"
                    placeholder="e.g. Assistant Commissioner" class="form-input @error('designation') is-invalid @enderror">
                @error('designation') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="rti_type">RTI officer type</label>
                <select id="rti_type" name="rti_type" class="form-input @error('rti_type') is-invalid @enderror">
                    @foreach(\App\Models\RtiOfficer::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected(old('rti_type', $item->rti_type) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('rti_type') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        {{-- Location --}}
        <div class="form-row">
            <div class="form-group">
                <label for="district">District <span class="hint">(the province is filled in from the district)</span></label>
                <select id="district" name="district" class="form-input @error('district') is-invalid @enderror">
                    <option value="">—</option>
                    @foreach(collect(\App\Models\RtiOfficer::DISTRICTS)->groupBy(fn ($p) => $p, true) as $province => $districts)
                        <optgroup label="{{ \App\Models\RegionalOffice::PROVINCES[$province] }}">
                            @foreach($districts as $district => $p)
                                <option value="{{ $district }}" @selected(old('district', $item->district) === $district)>{{ $district }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('district') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="province-display">Province</label>
                <input type="text" id="province-display" class="form-input" value="{{ $item->province_label }}" readonly tabindex="-1">
            </div>
        </div>

        <div class="form-row form-row-3">
            @foreach([1, 2, 3] as $n)
                <div class="form-group">
                    <label for="address_{{ $n }}">Address line {{ $n }}</label>
                    <input type="text" id="address_{{ $n }}" name="address_{{ $n }}" value="{{ old("address_{$n}", $item->{"address_{$n}"}) }}"
                        maxlength="255" class="form-input @error("address_{$n}") is-invalid @enderror">
                    @error("address_{$n}") <small class="form-error">{{ $message }}</small> @enderror
                </div>
            @endforeach
        </div>

        {{-- Contact --}}
        <div class="form-row form-row-3">
            @foreach(['telephone' => 'Telephone', 'fax' => 'Fax', 'mobile' => 'Mobile no.'] as $field => $label)
                <div class="form-group">
                    <label for="{{ $field }}">{{ $label }}</label>
                    <input type="tel" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $item->$field) }}" maxlength="50"
                        class="form-input @error($field) is-invalid @enderror">
                    @error($field) <small class="form-error">{{ $message }}</small> @enderror
                </div>
            @endforeach
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $item->email) }}" maxlength="255"
                    class="form-input @error('email') is-invalid @enderror">
                @error('email') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="sort_order">Display order <span class="hint">(lower numbers show first)</span></label>
                <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $item->sort_order) }}"
                    class="form-input @error('sort_order') is-invalid @enderror">
                @error('sort_order') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-checks">
            <label class="form-check">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $item->is_published) ? 'checked' : '' }}>
                <span><strong>Show on website</strong> – on the Right to Information page (untick to hide)</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Save Changes' : 'Add RTI Officer' }}</button>
            <a href="{{ route('admin.rti-officers.index', ['level' => $item->office_level]) }}" class="btn btn-light">Cancel</a>
        </div>
    </form>

    @push('scripts')
        <script>
            (function () {
                // Branch list only for regional officers
                const level = document.getElementById('office_level');
                const branch = document.getElementById('regional-office-field');
                level.addEventListener('change', () => { branch.hidden = level.value !== 'regional'; });

                // Province follows the district
                const provinces = @json(collect(\App\Models\RtiOfficer::DISTRICTS)->map(fn ($p) => \App\Models\RegionalOffice::PROVINCES[$p]));
                const district = document.getElementById('district');
                const province = document.getElementById('province-display');
                district.addEventListener('change', () => { province.value = provinces[district.value] || ''; });
            })();
        </script>
    @endpush

@endsection
