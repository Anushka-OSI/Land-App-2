<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\RequiresAllLanguages;
use App\Http\Controllers\Controller;
use App\Models\CoreValue;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin → Vision, Mission & Values: the "Our Values" list on About Us → Overview (+ the vision & mission box). */
class CoreValueController extends Controller
{
    use RequiresAllLanguages;

    public function index()
    {
        $values = CoreValue::ordered()->get();

        return view('admin.values.index', compact('values'));
    }

    public function create()
    {
        return view('admin.values.form', ['item' => new CoreValue([
            'icon' => 'check-circle',
            'sort_order' => (int) CoreValue::max('sort_order') + 10,
            'is_published' => true,
        ])]);
    }

    public function store(Request $request)
    {
        CoreValue::create($this->validated($request));

        return redirect()->route('admin.values.index')->with('success', 'Value added.');
    }

    public function edit(CoreValue $value)
    {
        return view('admin.values.form', ['item' => $value]);
    }

    public function update(Request $request, CoreValue $value)
    {
        $value->update($this->validated($request));

        return redirect()->route('admin.values.index')->with('success', 'Value updated.');
    }

    public function destroy(CoreValue $value)
    {
        $value->delete();

        return redirect()->route('admin.values.index')->with('success', 'Value deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'          => 'nullable|string|max:255',
            'title_si'       => 'nullable|string|max:255',
            'title_ta'       => 'nullable|string|max:255',
            'description'    => 'nullable|string|max:1000',
            'description_si' => 'nullable|string|max:1000',
            'description_ta' => 'nullable|string|max:1000',
            'icon'           => ['required', Rule::in(array_keys(CoreValue::ICONS))],
            'sort_order'     => 'required|integer|min:0|max:100000',
        ], [], [
            'sort_order' => 'display order',
        ]);

        $this->checkAllLanguages($data, [
            'Value' => self::englishBaseColumns('title'),
        ], [
            'Description' => self::englishBaseColumns('description'),
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
