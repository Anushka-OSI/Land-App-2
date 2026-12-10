<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * The small portrait of the Regional Commissioner shown on
 * Contact Us → Regional Offices. Uploaded in Admin → Regional Offices.
 */
class RegionalCommissioner
{
    /** site_settings key holding the stored file path. */
    public const KEY = 'regional_commissioner.photo';

    /** Largest photo upload, in KB. */
    public const MAX_PHOTO_KB = 5120;

    private const DISK = 'public';

    private const FOLDER = 'regional-commissioner';

    /** Stored path, or null when there is no photo. */
    public static function photo(): ?string
    {
        $value = SiteSetting::many([self::KEY])[self::KEY];

        return filled($value) ? $value : null;
    }

    /** Public URL of the photo, or null when there is none. */
    public static function photoUrl(): ?string
    {
        $photo = self::photo();

        return $photo ? asset('storage/' . $photo) : null;
    }

    /** Replace the current photo with a new upload. */
    public static function save(UploadedFile $file): void
    {
        self::remove();

        $path = $file->store(self::FOLDER, self::DISK);
        SiteSetting::putMany([self::KEY => $path]);
    }

    /** Delete the photo file and forget the setting. */
    public static function remove(): void
    {
        $photo = self::photo();

        if ($photo) {
            Storage::disk(self::DISK)->delete($photo);
        }

        SiteSetting::putMany([self::KEY => null]);
    }
}
