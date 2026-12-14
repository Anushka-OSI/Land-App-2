<?php

namespace App\Models;

use App\Models\Concerns\HasSimpleTranslations;
use App\Support\Languages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * A document on the Downloads page (Admin → Downloads), in one category.
 * Title in English (`title`) with Sinhala / Tamil in `title_si` / `title_ta`.
 * The file is on the private `local` disk and served by DownloadController@file:
 * PDFs, images and text open in the browser, other types are downloaded.
 */
class Download extends Model
{
    use HasFactory, HasSimpleTranslations;

    public const DISK = 'local';
    public const FOLDER = 'downloads';
    public const MAX_KB = 20480; // 20 MB

    /** Same file types as News documents (extension => Content-Type). */
    public const TYPES = NewsDocument::TYPES;
    public const VIEWABLE = NewsDocument::VIEWABLE;

    protected $fillable = [
        'download_category_id',
        'title', 'title_si', 'title_ta',
        'language', 'path', 'original_name', 'extension', 'size',
        'path_si', 'original_name_si', 'extension_si', 'size_si',
        'path_ta', 'original_name_ta', 'extension_ta', 'size_ta',
        'sort_order', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
        'size' => 'integer',
        'size_si' => 'integer',
        'size_ta' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(DownloadCategory::class, 'download_category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->ordered();
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Shown to visitors only when the document and its category (and that category's main category) are published. */
    public function isVisible(): bool
    {
        return $this->is_published && (bool) $this->category?->isShown();
    }

    public function canView(): bool
    {
        return in_array($this->extension, self::VIEWABLE, true);
    }

    public function contentType(): string
    {
        return self::TYPES[$this->extension] ?? 'application/octet-stream';
    }

    /** File name when downloading: the title in the visitor's language + extension. */
    public function downloadName(): string
    {
        $name = trim(preg_replace('/[\\\\\/:*?"<>|\x00-\x1F]+/u', ' ', (string) $this->textIn('title'))) ?: 'document';

        return $name . '.' . $this->extension;
    }

    /** "1.4 MB", "820 KB" */
    public function sizeLabel(): string
    {
        return $this->size >= 1024 * 1024
            ? number_format($this->size / 1024 / 1024, 1) . ' MB'
            : max(1, (int) round($this->size / 1024)) . ' KB';
    }

    /** "PDF", "Word", "Excel" … */
    public function typeLabel(): string
    {
        return match ($this->extension) {
            'pdf' => 'PDF',
            'doc', 'docx', 'odt' => 'Word',
            'xls', 'xlsx', 'ods' => 'Excel',
            'ppt', 'pptx' => 'PowerPoint',
            'jpg', 'jpeg', 'png' => __('Image'),
            default => strtoupper($this->extension),
        };
    }

    /** "සිංහල" etc. for a language-specific document, null when it is for every language. */
    public function languageLabel(): ?string
    {
        return $this->language ? Languages::native($this->language) : null;
    }

    /** ASCII file name for old browsers (from the English title), e.g. "application-forms.pdf". */
    public function asciiDownloadName(): string
    {
        return (Str::slug((string) $this->title) ?: 'document') . '.' . $this->extension;
    }

    /** Opens in the browser when possible; `$download` always downloads (?save=1). */
    public function url(bool $download = false): string
    {
        return route('downloads.file', ['download' => $this->id] + ($download ? ['save' => 1] : []));
    }

    /** Text the search box matches: title in every language, category (and main category) name, file name. */
    public function searchText(): string
    {
        $main = $this->category?->parent_id ? $this->category->parent : null;

        return mb_strtolower(implode(' ', array_filter([
            $this->title, $this->title_si, $this->title_ta,
            $this->category?->title, $this->category?->title_si, $this->category?->title_ta,
            $main?->title, $main?->title_si, $main?->title_ta,
            $this->original_name, $this->typeLabel(),
        ])));
    }

    public function deleteFile(): void
    {
        Storage::disk(self::DISK)->delete(array_filter([$this->path, $this->path_si, $this->path_ta]));
    }

    public function filePathFor(string $language): ?string
    {
        return match ($language) {
            'si' => $this->path_si,
            'ta' => $this->path_ta,
            default => $this->path,
        };
    }

    public function fileExtensionFor(string $language): ?string
    {
        return match ($language) {
            'si' => $this->extension_si,
            'ta' => $this->extension_ta,
            default => $this->extension,
        };
    }

    public function fileNameFor(string $language): ?string
    {
        return match ($language) {
            'si' => $this->original_name_si,
            'ta' => $this->original_name_ta,
            default => $this->original_name,
        };
    }

    public function fileSizeFor(string $language): ?int
    {
        return match ($language) {
            'si' => $this->size_si,
            'ta' => $this->size_ta,
            default => $this->size,
        };
    }

    public function languageFileUrl(string $language): string
    {
        return route('downloads.file.language', ['download' => $this->id, 'language' => $language]);
    }

    protected static function booted(): void
    {
        static::deleting(fn (Download $download) => $download->deleteFile());
    }
}
