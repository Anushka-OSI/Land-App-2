<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\RequiresAllLanguages;
use App\Http\Controllers\Controller;
use App\Models\RelatedLink;
use Illuminate\Http\Request;

/** Admin → Related Organizations: the "Related Government Organizations" links in the site footer. */
class RelatedLinkController extends Controller
{
    use RequiresAllLanguages;

    public function index()
    {
        $links = RelatedLink::ordered()->get();

        return view('admin.related-links.index', compact('links'));
    }

    public function create()
    {
        return view('admin.related-links.form', ['item' => new RelatedLink([
            'sort_order' => (int) RelatedLink::max('sort_order') + 10,
            'is_published' => true,
        ])]);
    }

    public function store(Request $request)
    {
        RelatedLink::create($this->validated($request));

        return redirect()->route('admin.related-links.index')->with('success', 'Organization added.');
    }

    public function edit(RelatedLink $relatedLink)
    {
        return view('admin.related-links.form', ['item' => $relatedLink]);
    }

    public function update(Request $request, RelatedLink $relatedLink)
    {
        $relatedLink->update($this->validated($request));

        return redirect()->route('admin.related-links.index')->with('success', 'Organization updated.');
    }

    public function destroy(RelatedLink $relatedLink)
    {
        $relatedLink->delete();

        return redirect()->route('admin.related-links.index')->with('success', 'Organization deleted.');
    }

    private function validated(Request $request): array
    {
        // "www.survey.gov.lk" → "https://www.survey.gov.lk"
        $url = trim((string) $request->input('url'));
        if ($url !== '' && ! preg_match('#^https?://#i', $url)) {
            $request->merge(['url' => 'https://' . $url]);
        }

        $data = $request->validate([
            'name'       => 'nullable|string|max:255',
            'name_si'    => 'nullable|string|max:255',
            'name_ta'    => 'nullable|string|max:255',
            'url'        => 'required|url:http,https|max:500',
            'sort_order' => 'required|integer|min:0|max:100000',
        ], [
            'url.required' => 'Please enter the organization’s website address.',
            'url.url' => 'Enter a full website address, e.g. https://www.survey.gov.lk',
        ], [
            'url' => 'website address',
            'sort_order' => 'display order',
        ]);

        $this->checkAllLanguages($data, [
            'Organization name' => self::englishBaseColumns('name'),
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
