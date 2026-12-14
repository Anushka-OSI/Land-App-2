<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\RequiresAllLanguages;
use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\DownloadCategory;
use App\Support\Languages;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Admin → Downloads: the documents on the Downloads page, each in one category. */
class DownloadController extends Controller
{
    use RequiresAllLanguages;

    public function index(Request $request)
    {
        $categories = DownloadCategory::tree();

        // a main category also lists its sub-categories' documents
        $categoryIds = $categories->filter(fn ($c) => $c->id === $request->integer('category') || $c->parent_id === $request->integer('category'))
            ->pluck('id')->all();

        $downloads = Download::with('category.parent')
            ->when($request->filled('category'), fn ($q) => $q->whereIn('download_category_id', $categoryIds ?: [0]))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->query('q')) . '%';
                $q->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('title_si', 'like', $term)
                    ->orWhere('title_ta', 'like', $term)->orWhere('original_name', 'like', $term));
            })
            ->orderBy(DownloadCategory::select('sort_order')->whereColumn('download_categories.id', 'downloads.download_category_id'))
            ->ordered()
            ->paginate(25)
            ->withQueryString();

        return view('admin.downloads.index', compact('downloads', 'categories'));
    }

    public function create(Request $request)
    {
        $categories = DownloadCategory::tree();
        if ($categories->isEmpty()) {
            return redirect()->route('admin.downloads.categories.create')
                ->with('error', 'Add a category first – every document belongs to a category.');
        }

        $categoryId = $request->integer('category') ?: $categories->first()->id;

        return view('admin.downloads.form', [
            'item' => new Download([
                'download_category_id' => $categoryId,
                'sort_order' => (int) Download::where('download_category_id', $categoryId)->max('sort_order') + 10,
                'is_published' => true,
            ]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $download = new Download($this->validated($request, true));
        foreach (['en' => 'file', 'si' => 'file_si', 'ta' => 'file_ta'] as $language => $field) {
            $this->storeFile($request->file($field), $download, $language);
        }
        $download->save();

        return redirect()->route('admin.downloads.index', ['category' => $download->download_category_id])
            ->with('success', 'Document added.');
    }

    public function edit(Download $download)
    {
        return view('admin.downloads.form', ['item' => $download, 'categories' => DownloadCategory::tree()]);
    }

    public function update(Request $request, Download $download)
    {
        $download->fill($this->validated($request, false));

        $oldPaths = [];
        foreach (['en' => 'file', 'si' => 'file_si', 'ta' => 'file_ta'] as $language => $field) {
            if ($request->hasFile($field)) {
                $oldPaths[] = $download->filePathFor($language);
                $this->storeFile($request->file($field), $download, $language);
            }
        }
        $download->save();
        Storage::disk(Download::DISK)->delete(array_filter($oldPaths));

        return redirect()->route('admin.downloads.index', ['category' => $download->download_category_id])
            ->with('success', 'Document updated.');
    }

    public function destroy(Download $download)
    {
        $download->delete(); // also deletes the file

        return back()->with('success', 'Document deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'download_category_id' => ['required', 'integer', Rule::exists('download_categories', 'id')],
            'title'       => 'nullable|string|max:255',
            'title_si'    => 'nullable|string|max:255',
            'title_ta'    => 'nullable|string|max:255',
            'language'    => ['nullable', Rule::in(Languages::codes())],
            'file'        => [$creating ? 'required' : 'nullable', 'file', 'max:' . Download::MAX_KB, 'extensions:' . implode(',', array_keys(Download::TYPES))],
            'file_si'     => [$creating ? 'required' : 'nullable', 'file', 'max:' . Download::MAX_KB, 'extensions:' . implode(',', array_keys(Download::TYPES))],
            'file_ta'     => [$creating ? 'required' : 'nullable', 'file', 'max:' . Download::MAX_KB, 'extensions:' . implode(',', array_keys(Download::TYPES))],
            'sort_order'  => 'required|integer|min:0|max:100000',
        ], [
            'file.required' => 'Please choose the English document file.',
            'file_si.required' => 'Please choose the Sinhala document file.',
            'file_ta.required' => 'Please choose the Tamil document file.',
            'file.max' => 'The file must be 20 MB or smaller.',
            'file.uploaded' => 'The file failed to upload. It must be 20 MB or smaller.',
            'file.extensions' => 'The file must be a PDF, Word, Excel, PowerPoint, OpenDocument, text, JPG or PNG file.',
        ], [
            'download_category_id' => 'category',
            'title' => 'document name',
            'sort_order' => 'display order',
        ]);

        $this->checkAllLanguages($data, [
            'Document name' => self::englishBaseColumns('title'),
        ]);

        unset($data['file'], $data['file_si'], $data['file_ta']);
        $data['language'] = $data['language'] ?? null;
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function storeFile(UploadedFile $file, Download $download, string $language): void
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $suffix = $language === 'en' ? '' : "_{$language}";

        $download->fill([
            "path{$suffix}" => $file->storeAs(Download::FOLDER, Str::uuid() . '.' . $extension, Download::DISK),
            "original_name{$suffix}" => mb_substr($file->getClientOriginalName(), 0, 255),
            "extension{$suffix}" => $extension,
            "size{$suffix}" => $file->getSize(),
        ]);
    }
}
