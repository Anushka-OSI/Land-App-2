<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A News item or an Announcement in English / Sinhala / Tamil, with optional documents
 * (Admin → News & Announcements). 'category' is 'news' or 'announcement'.
 */
class News extends Model
{
    use HasFactory, HasTranslations;

    public const NEWS = 'news';
    public const ANNOUNCEMENT = 'announcement';

    /** Types an item can have, with their (English) labels. */
    public const CATEGORIES = [
        self::NEWS => 'News',
        self::ANNOUNCEMENT => 'Announcement',
    ];

    protected $table = 'news';

    protected $attributes = [
        'category' => self::NEWS,
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_published' => 'boolean',
    ];

    public function getFillable()
    {
        return array_merge(static::translatableColumns(), ['category', 'published_at', 'is_published']);
    }

    public function isAnnouncement(): bool
    {
        return $this->category === self::ANNOUNCEMENT;
    }

    /** Only news items (not announcements). */
    public function scopeNewsOnly(Builder $query): Builder
    {
        return $query->where('category', self::NEWS);
    }

    /** Only announcements. */
    public function scopeAnnouncements(Builder $query): Builder
    {
        return $query->where('category', self::ANNOUNCEMENT);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(NewsDocument::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Documents for a visitor reading in $lang: that language and "all languages" first,
     * then the versions in the other languages. Uses the loaded "documents" relation.
     */
    public function documentsFor(string $lang)
    {
        return $this->documents
            ->sortBy(fn (NewsDocument $d) => [$d->language === null || $d->language === $lang ? 0 : 1, $d->sort_order, $d->id])
            ->values();
    }

    /** Only items visible on the public website, newest first. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderByDesc('published_at')->orderByDesc('id');
    }

    protected static function booted(): void
    {
        // Remove the document files too (rows are removed by the foreign key)
        static::deleting(function (News $news) {
            $news->documents->each->deleteFile();
        });
    }
}
