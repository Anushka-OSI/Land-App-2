<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegionalOffice;
use App\Models\RtiOfficer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin → RTI Officers: the Head Office and Regional Office tables on the Right to Information page. */
class RtiOfficerController extends Controller
{
    public function index(Request $request)
    {
        // One table at a time: Head Office (default) or Regional Offices
        $level = $request->query('level') === 'regional' ? 'regional' : 'head_office';

        $officers = RtiOfficer::with('regionalOffice')
            ->where('office_level', $level)
            ->when($level === 'regional' && $request->filled('office'), fn ($q) => $q->where('regional_office_id', $request->query('office')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->query('q') . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('designation', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->ordered()
            ->get();

        $offices = $level === 'regional' ? RegionalOffice::ordered()->get() : collect();

        return view('admin.rti-officers.index', compact('officers', 'level', 'offices'));
    }

    public function create(Request $request)
    {
        $level = $request->query('level') === 'regional' ? 'regional' : 'head_office';

        return $this->form(new RtiOfficer([
            'office_level' => $level,
            'rti_type' => 'information_officer',
            'sort_order' => (int) RtiOfficer::max('sort_order') + 10,
            'is_published' => true,
        ]));
    }

    public function store(Request $request)
    {
        $officer = RtiOfficer::create($this->validated($request));

        return redirect()->route('admin.rti-officers.index', ['level' => $officer->office_level])->with('success', 'RTI officer added.');
    }

    public function edit(RtiOfficer $rtiOfficer)
    {
        return $this->form($rtiOfficer);
    }

    public function update(Request $request, RtiOfficer $rtiOfficer)
    {
        $rtiOfficer->update($this->validated($request));

        return redirect()->route('admin.rti-officers.index', ['level' => $rtiOfficer->office_level])->with('success', 'RTI officer updated.');
    }

    public function destroy(RtiOfficer $rtiOfficer)
    {
        $rtiOfficer->delete();

        return redirect()->route('admin.rti-officers.index', ['level' => $rtiOfficer->office_level])->with('success', 'RTI officer deleted.');
    }

    private function form(RtiOfficer $item)
    {
        return view('admin.rti-officers.form', [
            'item' => $item,
            'offices' => RegionalOffice::ordered()->get(),
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'office_level'       => ['required', Rule::in(array_keys(RtiOfficer::LEVELS))],
            'regional_office_id' => 'nullable|required_if:office_level,regional|exists:regional_offices,id',
            'title'              => ['nullable', Rule::in(RtiOfficer::TITLES)],
            'name'               => 'required|string|max:255',
            'designation'        => 'nullable|string|max:255',
            'rti_type'           => ['required', Rule::in(array_keys(RtiOfficer::TYPES))],
            'district'           => ['nullable', Rule::in(array_keys(RtiOfficer::DISTRICTS))],
            'address_1'          => 'nullable|string|max:255',
            'address_2'          => 'nullable|string|max:255',
            'address_3'          => 'nullable|string|max:255',
            'telephone'          => 'nullable|string|max:50',
            'fax'                => 'nullable|string|max:50',
            'mobile'             => 'nullable|string|max:50',
            'email'              => 'nullable|email|max:255',
            'sort_order'         => 'required|integer|min:0|max:100000',
        ], [
            'regional_office_id.required_if' => 'Please choose the regional office branch.',
        ], [
            'office_level' => 'office',
            'regional_office_id' => 'regional office',
            'rti_type' => 'RTI officer type',
            'address_1' => 'address line 1',
            'address_2' => 'address line 2',
            'address_3' => 'address line 3',
            'sort_order' => 'display order',
        ]);

        if ($data['office_level'] === 'head_office') {
            $data['regional_office_id'] = null;
        }
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
