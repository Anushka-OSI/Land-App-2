<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\DownloadCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Downloads page: a search box and the document categories (Admin → Downloads).
 * Hovering / tapping a category lists its documents. The search filters as you type (JavaScript);
 * without JavaScript the form sends ?q= and the matching documents are listed by the server.
 */
class DownloadController extends Controller
{
    public function index(Request $request)
    {
        // Main categories (the cards) with their own documents and their sub-categories' documents
        $categories = DownloadCategory::published()->topLevel()
            ->with([
                'downloads' => fn ($q) => $q->published(),
                'children' => fn ($q) => $q->published()->with(['downloads' => fn ($q) => $q->published()]),
            ])
            ->get()
            // every published category is shown, also before it has documents
            ->each(fn (DownloadCategory $category) => $category->children->each->setRelation('parent', $category));

        // every visible document, in page order (for the search results)
        $documents = $categories->flatMap(fn (DownloadCategory $category) => $category->downloads
            ->each->setRelation('category', $category)
            ->concat($category->children->flatMap(fn (DownloadCategory $sub) => $sub->downloads->each->setRelation('category', $sub))));

        $query = trim(mb_substr((string) $request->query('q', ''), 0, 100));

        return view('downloads', compact('categories', 'documents', 'query'));
    }

    /**
     * One main category's page: its own documents, then each sub-category's documents under a heading.
     * A sub-category has no page of its own – it goes to its main category's page, at its heading.
     */
    public function category(DownloadCategory $category)
    {
        $category->load('parent');
        abort_unless($category->isShown(), 404);

        if ($category->parent) {
            return redirect()->to(route('downloads.category', $category->parent) . '#dl-sub-' . $category->id);
        }

        $category->load([
            'downloads' => fn ($q) => $q->published(),
            'children' => fn ($q) => $q->published()->with(['downloads' => fn ($q) => $q->published()]),
        ]);
        $category->children->each->setRelation('parent', $category);

        // The other main categories, for quick switching at the bottom of the page
        $others = DownloadCategory::published()->topLevel()->whereKeyNot($category->id)->get();

        return view('downloads-category', compact('category', 'others'));
    }

    /** Opens the document in the browser (PDF, images, text) or downloads it (?save=1, other types). */
    public function file(Request $request, Download $download): StreamedResponse
    {
        return $this->streamFile($request, $download, 'en');
    }

    public function languageFile(Request $request, Download $download, string $language): StreamedResponse
    {
        return $this->streamFile($request, $download, $language);
    }

    private function streamFile(Request $request, Download $download, string $language): StreamedResponse
    {
        $download->load('category.parent');
        $visible = $download->isVisible();
        abort_unless($visible || $request->user()?->is_admin, 404);

        $disk = Storage::disk(Download::DISK);
        $path = $download->filePathFor($language);
        $extension = $download->fileExtensionFor($language);
        abort_unless($path && $extension && $disk->exists($path), 404);

        $inline = in_array($extension, Download::VIEWABLE, true) && ! $request->boolean('save');
        $name = trim(preg_replace('/[\\\\\/:*?"<>|\x00-\x1F]+/u', ' ', pathinfo($download->fileNameFor($language) ?: 'document', PATHINFO_FILENAME))) ?: 'document';

        return $disk->response($path, null, [
            'Content-Type' => Download::TYPES[$extension] ?? 'application/octet-stream',
            // Name in the visitor's language, with an English (ASCII) name for older browsers
            'Content-Disposition' => HeaderUtils::makeDisposition(
                $inline ? HeaderUtils::DISPOSITION_INLINE : HeaderUtils::DISPOSITION_ATTACHMENT,
                $name . '.' . $extension,
                (\Illuminate\Support\Str::slug((string) $download->title) ?: 'document') . '.' . $extension,
            ),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $visible ? 'public, max-age=3600' : 'private, no-store',
        ]);
    }
}
