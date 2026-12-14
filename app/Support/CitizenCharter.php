<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CitizenCharter
{
    public const KEY = 'about.citizen_charter';
    public const MAX_KB = 10240;
    private const DISK = 'public';
    private const FOLDER = 'citizen-charter';

    public static function path(): ?string
    {
        $value = SiteSetting::many([self::KEY])[self::KEY];

        return filled($value) ? $value : null;
    }

    public static function url(): ?string
    {
        $path = self::path();

        return $path ? asset('storage/' . $path) : null;
    }

    public static function save(UploadedFile $file): void
    {
        self::remove();

        $path = $file->store(self::FOLDER, self::DISK);
        SiteSetting::putMany([self::KEY => $path]);
    }

    public static function remove(): void
    {
        $path = self::path();

        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }

        SiteSetting::putMany([self::KEY => null]);
    }
}
