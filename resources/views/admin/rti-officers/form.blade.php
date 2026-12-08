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
                <label for="office_level">Office level</label>
                <select id="office_level" name="office_level" class="form-input @error('office_level') is-invalid @enderror">
                    @foreach(\App\Models\RtiOfficer::LEVELS as $key => $label)
                        <option value="{{ $key }}" @selected($level === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <small class="hint">Which table on the website this officer appears in.</small>
                @error('office_level') <small class="form-error">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="office">Office</label>
                <input type="text" id="office" name="office" value="{{ old('office', $item->office) }}" maxlength="255"
                    placeholder="e.g. Colombo District Office" class="form-input @error('office') is-invalid @enderror">
                <small class="hint">Shown in the “Office” column – type any name you like.</small>
                @error('office') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        {{-- Officer --}}
        <div class="form-row">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="255"
                    placeholder="e.g. A. B. Perera" class="form-input @error('name') is-invalid @enderror">
                @error('name') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-row">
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

        <div class="form-row">
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3" maxlength="1000"
                    class="form-input @error('address') is-invalid @enderror">{{ old('address', $item->address) }}</textarea>
                @error('address') <small class="form-error">{{ $message }}</small> @enderror
            </div>
        </div>

        {{-- Contact --}}
        <div class="form-row">
            <div class="form-group">
                <label for="telephone">Telephone</label>
                <input type="tel" id="telephone" name="telephone" value="{{ old('telephone', $item->telephone) }}" maxlength="50"
                    class="form-input @error('telephone') is-invalid @enderror">
                @error('telephone') <small class="form-error">{{ $message }}</small> @enderror
            </div>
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
                // Province follows the district
                const provinces = @json(collect(\App\Models\RtiOfficer::DISTRICTS)->map(fn ($p) => \App\Models\RegionalOffice::PROVINCES[$p]));
                const district = document.getElementById('district');
                const province = document.getElementById('province-display');
                district.addEventListener('change', () => { province.value = provinces[district.value] || ''; });
            })();
        </script>
    @endpush

@endsection
