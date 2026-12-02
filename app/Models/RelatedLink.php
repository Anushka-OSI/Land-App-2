<?php

namespace App\Models;

use App\Models\Concerns\HasSimpleTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A related government organization in the site footer (Admin → Related Organizations).
 * Name in English (`name`) with Sinhala / Tamil in `name_si` / `name_ta`; opens `url` in a new tab.
 */
class RelatedLink extends Model
{
    use HasFactory, HasSimpleTranslations;

    protected $fillable = [
        'name', 'name_si', 'name_ta',
        'url', 'sort_order', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->ordered();
    }

    /** Display order (lower first), then oldest first. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** "www.survey.gov.lk" – the address without https:// (admin list). */
    public function host(): string
    {
        return preg_replace('#^https?://#i', '', rtrim((string) $this->url, '/'));
    }
}
