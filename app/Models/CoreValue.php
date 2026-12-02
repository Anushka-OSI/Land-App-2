<?php

namespace App\Models;

use App\Models\Concerns\HasSimpleTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * One of "Our Values" on About Us → Overview (Admin → Vision, Mission & Values).
 * Title and description in English (`title`, `description`) with Sinhala / Tamil in `_si` / `_ta`.
 */
class CoreValue extends Model
{
    use HasFactory, HasSimpleTranslations;

    /** Icons the admin can pick from (names in components/icon.blade.php => label). */
    public const ICONS = [
        'shield-check' => 'Shield (integrity)',
        'check-circle' => 'Tick (accountability)',
        'search' => 'Magnifier (transparency)',
        'users' => 'People (teamwork)',
        'user' => 'Person (citizen focus)',
        'chat' => 'Speech bubble (communication)',
        'clock' => 'Clock (efficiency)',
        'clipboard-check' => 'Clipboard (quality)',
        'document-text' => 'Document (records)',
        'globe' => 'Globe',
        'map' => 'Map',
        'home' => 'Home',
        'office-building' => 'Building',
    ];

    protected $fillable = [
        'title', 'title_si', 'title_ta',
        'description', 'description_si', 'description_ta',
        'icon', 'sort_order', 'is_published',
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

    /** Icon name, falling back to a tick when the stored one is no longer offered. */
    public function getIconNameAttribute(): string
    {
        return array_key_exists($this->icon, self::ICONS) ? $this->icon : 'check-circle';
    }
}
