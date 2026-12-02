<?php

namespace App\Models;

use App\Models\Concerns\HasSimpleTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * A group of documents on the Downloads page (Admin → Downloads → Categories), e.g. "Circulars".
 * A main category is a card on the page; a sub-category (parent_id set, e.g. HR Management → Training Plans)
 * is a heading inside its main category's document list.
 * Name and subtitle in English (`title`, `subtitle`) with Sinhala / Tamil in `_si` / `_ta`.
 */
class DownloadCategory extends Model
{
    use HasFactory, HasSimpleTranslations;

    /** Icons the admin can pick from (names in components/icon.blade.php => label). */
    public const ICONS = [
        'document-text' => 'Document',
        'clipboard-check' => 'Form / checklist',
        'newspaper' => 'Gazette / newspaper',
        'speakerphone' => 'Notice / circular',
        'shield-check' => 'Act / regulation',
        'cash' => 'Finance / payment',
        'calendar' => 'Calendar / schedule',
        'chart-bar' => 'Chart / progress',
        'academic-cap' => 'Training / education',
        'star' => 'Achievement / award',
        'map' => 'Map / survey',
        'office-building' => 'Office / institution',
        'users' => 'People / staff',
        'information-circle' => 'Information / guide',
        'question-mark-circle' => 'Help / FAQ',
        'photograph' => 'Images',
        'calculator' => 'Calculation / fees',
        'globe' => 'General',
        'download' => 'Download',
    ];

    /** Circle colours (same as the homepage Popular Services tiles). */
    public const COLORS = [
        'teal' => 'Teal',
        'amber' => 'Amber',
        'terracotta' => 'Terracotta',
        'slate' => 'Slate blue',
        'plum' => 'Plum',
        'leaf' => 'Leaf green',
    ];

    protected $fillable = [
        'parent_id',
        'title', 'title_si', 'title_ta',
        'subtitle', 'subtitle_si', 'subtitle_ta',
        'icon', 'color', 'sort_order', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }

    /** The main category of a sub-category (null for a main category). */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** Sub-categories, e.g. HR Management → Training Plans (one level only). */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /** Main categories – the cards on the Downloads page. */
    public function scopeTopLevel(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /** Shown to visitors: published, and (for a sub-category) its main category is published too. */
    public function isShown(): bool
    {
        return $this->is_published && (! $this->parent_id || $this->parent?->is_published);
    }

    /** "HR Management › Training Plans" in the visitor's language (or English with $english). */
    public function path(bool $english = false): string
    {
        $name = fn (self $c) => $english ? $c->title : $c->textIn('title');

        return ($this->parent_id && $this->parent ? $name($this->parent) . ' › ' : '') . $name($this);
    }

    /** Every category in display order, each main category followed by its sub-categories (parent relation set). */
    public static function tree(?Collection $all = null): Collection
    {
        $groups = ($all ?? static::ordered()->get())->groupBy(fn (self $c) => $c->parent_id ?? 0);

        return ($groups[0] ?? collect())->flatMap(fn (self $main) => collect([$main])->concat(
            ($groups[$main->id] ?? collect())->each->setRelation('parent', $main)
        ))->values();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->ordered();
    }

    /** Display order (lower first), then oldest first. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getIconNameAttribute(): string
    {
        return array_key_exists($this->icon, self::ICONS) ? $this->icon : 'document-text';
    }

    public function getColorNameAttribute(): string
    {
        return array_key_exists($this->color, self::COLORS) ? $this->color : 'teal';
    }
}
