<?php

namespace App\Models;

use App\Models\Concerns\HasSimpleTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * A person shown in "Our Ministers" on the homepage (Admin → Ministers).
 * Name and designation in English (`name`, `designation`) with Sinhala / Tamil in `_si` / `_ta`.
 */
class Minister extends Model
{
    use HasFactory, HasSimpleTranslations;

    /** How many are shown on the homepage. */
    public const HOMEPAGE_LIMIT = 4;

    /** Largest photo upload, in KB. */
    public const MAX_PHOTO_KB = 5120;

    protected $fillable = [
        'name', 'name_si', 'name_ta',
        'designation', 'designation_si', 'designation_ta',
        'photo',
        'sort_order', 'is_published',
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

    /** Public URL of the photo, or null when there is none. */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    /** Initials for the placeholder when there is no photo, e.g. "AP". */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim(preg_replace('/^(Hon\.?|Dr\.?|Mr\.?|Mrs\.?|Ms\.?)\s+/i', '', (string) $this->name)));

        return mb_strtoupper(implode('', array_map(fn ($w) => mb_substr($w, 0, 1), array_slice(array_filter($words), 0, 2))));
    }

    public function deletePhoto(): void
    {
        if ($this->photo) {
            Storage::disk('public')->delete($this->photo);
        }
    }

    protected static function booted(): void
    {
        static::deleting(fn (Minister $minister) => $minister->deletePhoto());
    }
}
