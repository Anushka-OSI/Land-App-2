<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A Right to Information officer, listed on the website's Right to Information page
 * (Admin → RTI Officers). Head Office and regional officers are shown in separate tables.
 * Labels in the constants are English; the website translates them with __().
 */
class RtiOfficer extends Model
{
    public const LEVELS = [
        'head_office' => 'Head Office',
        'regional'    => 'Regional Office',
    ];

    public const TYPES = [
        'information_officer' => 'Information Officer',
        'designated_officer'  => 'Designated Officer',
    ];

    public const TITLES = ['Mr.', 'Mrs.', 'Miss', 'Ms.', 'Dr.', 'Rev.', 'Eng.', 'Surv.'];

    /** The 25 districts of Sri Lanka => province key (see RegionalOffice::PROVINCES), grouped by province. */
    public const DISTRICTS = [
        'Colombo' => 'western', 'Gampaha' => 'western', 'Kalutara' => 'western',
        'Kandy' => 'central', 'Matale' => 'central', 'Nuwara Eliya' => 'central',
        'Galle' => 'southern', 'Matara' => 'southern', 'Hambantota' => 'southern',
        'Jaffna' => 'northern', 'Kilinochchi' => 'northern', 'Mannar' => 'northern', 'Vavuniya' => 'northern', 'Mullaitivu' => 'northern',
        'Batticaloa' => 'eastern', 'Ampara' => 'eastern', 'Trincomalee' => 'eastern',
        'Kurunegala' => 'north_western', 'Puttalam' => 'north_western',
        'Anuradhapura' => 'north_central', 'Polonnaruwa' => 'north_central',
        'Badulla' => 'uva', 'Monaragala' => 'uva',
        'Ratnapura' => 'sabaragamuwa', 'Kegalle' => 'sabaragamuwa',
    ];

    protected $fillable = [
        'office_level', 'regional_office_id',
        'title', 'name', 'designation', 'rti_type',
        'district',
        'address_1', 'address_2', 'address_3',
        'telephone', 'fax', 'mobile', 'email',
        'sort_order', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function regionalOffice(): BelongsTo
    {
        return $this->belongsTo(RegionalOffice::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->ordered();
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function isHeadOffice(): bool
    {
        return $this->office_level === 'head_office';
    }

    /** Province key, worked out from the district. */
    public function getProvinceAttribute(): ?string
    {
        return self::DISTRICTS[$this->district] ?? null;
    }

    /** Province name in English, e.g. "Western Province". */
    public function getProvinceLabelAttribute(): ?string
    {
        return RegionalOffice::PROVINCES[$this->province] ?? null;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->rti_type] ?? (string) $this->rti_type;
    }

    /** "Mr. A. B. Perera" */
    public function getFullNameAttribute(): string
    {
        return trim(($this->title ? $this->title . ' ' : '') . $this->name);
    }

    /** Address lines that are filled in. */
    public function addressLines(): array
    {
        return array_values(array_filter([$this->address_1, $this->address_2, $this->address_3], 'filled'));
    }
}
