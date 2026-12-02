<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\RequiresAllLanguages;
use App\Http\Controllers\Controller;
use App\Models\DownloadCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin → Downloads → Categories: the category cards on the Downloads page. */
class DownloadCategoryController extends Controller
{
    use RequiresAllLanguages;

    public function index()
    {
        $categories = DownloadCategory::tree(DownloadCategory::ordered()->withCount(['downloads', 'children'])->get());

        return view('admin.downloads.categories.index', compact('categories'));
    }

    public function create(Request $request)
    {
        $parentId = DownloadCategory::topLevel()->whereKey($request->integer('parent'))->value('id');

        return view('admin.downloads.categories.form', ['parents' => $this->parents(), 'item' => new DownloadCategory([
            'parent_id' => $parentId,
            'icon' => 'document-text',
            'color' => array_keys(DownloadCategory::COLORS)[DownloadCategory::count() % count(DownloadCategory::COLORS)],
            'sort_order' => (int) DownloadCategory::where('parent_id', $parentId)->max('sort_order') + 10,
            'is_published' => true,
        ])]);
    }

    public function store(Request $request)
    {
        DownloadCategory::create($this->validated($request, null));

        return redirect()->route('admin.downloads.categories.index')->with('success', 'Category added.');
    }

    public function edit(DownloadCategory $category)
    {
        return view('admin.downloads.categories.form', ['item' => $category, 'parents' => $this->parents($category)]);
    }

    public function update(Request $request, DownloadCategory $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.downloads.categories.index')->with('success', 'Category updated.');
    }

    /** Only an empty category can be deleted, so documents are never removed by accident. */
    public function destroy(DownloadCategory $category)
    {
        if ($count = $category->children()->count()) {
            return back()->with('error', "\"{$category->title}\" has {$count} sub-categor" . ($count === 1 ? 'y' : 'ies') . '. Move or delete them first.');
        }
        if ($count = $category->downloads()->count()) {
            return back()->with('error', "\"{$category->title}\" still has {$count} document(s). Move or delete them first.");
        }

        $category->delete();

        return redirect()->route('admin.downloads.categories.index')->with('success', 'Category deleted.');
    }

    /** Main categories a category can go under (not itself). */
    private function parents(?DownloadCategory $category = null)
    {
        return DownloadCategory::topLevel()->ordered()
            ->when($category?->exists, fn ($q) => $q->whereKeyNot($category->id))
            ->get();
    }

    private function validated(Request $request, ?DownloadCategory $category): array
    {
        $data = $request->validate([
            // only one level: the parent must be a main category, and a category with sub-categories stays a main one
            'parent_id'   => ['nullable', 'integer',
                Rule::exists('download_categories', 'id')->whereNull('parent_id'),
                Rule::notIn(array_filter([$category?->id])),
                Rule::prohibitedIf(fn () => $category?->children()->exists())],
            'title'       => 'nullable|string|max:255',
            'title_si'    => 'nullable|string|max:255',
            'title_ta'    => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'subtitle_si' => 'nullable|string|max:255',
            'subtitle_ta' => 'nullable|string|max:255',
            'icon'        => ['required', Rule::in(array_keys(DownloadCategory::ICONS))],
            'color'       => ['required', Rule::in(array_keys(DownloadCategory::COLORS))],
            'sort_order'  => 'required|integer|min:0|max:100000',
        ], [
            'parent_id.prohibited' => 'This category has sub-categories, so it must stay a main category.',
            'parent_id.exists' => 'Choose a main category (sub-categories cannot have their own sub-categories).',
        ], [
            'parent_id' => 'main category',
            'title' => 'category name',
            'subtitle' => 'short description',
            'sort_order' => 'display order',
        ]);

        $this->checkAllLanguages($data, [
            'Category name' => self::englishBaseColumns('title'),
        ], [
            'Short description' => self::englishBaseColumns('subtitle'),
        ]);

        $data['parent_id'] = $data['parent_id'] ?? null;
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
