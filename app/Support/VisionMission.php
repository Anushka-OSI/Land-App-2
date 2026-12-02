<?php

namespace App\Support;

use App\Models\SiteSetting;

/**
 * Vision and Mission on About Us → Overview, edited in Admin → Vision, Mission & Values.
 * Stored in site_settings as about.{field}_{lang}. Until the admin saves them, the original
 * wording below is shown (translated with the site's lang files).
 */
class VisionMission
{
    /** field => original English wording (keys in lang/si.json and lang/ta.json). */
    public const DEFAULTS = [
        'vision' => '"A settled Title for every land"',
        'vision_text' => 'Ensuring that every land parcel across Sri Lanka carries a certified, legally recognized, and unambiguous title of ownership to protect property rights for all generations.',
        'mission' => 'To contribute to establish an improved Land Management System in Sri Lanka through the process of Land Settlement and Title Registration that determines the ownership of state owned and private lands and confirm the title of every land parcel.',
        // one point per line
        'mission_points' => "Distinguish state-owned vs. private lands with absolute clarity\nExecute systematic registration of titles under Act No. 21 of 1998\nDeliver transparent and accessible land management services",
    ];

    private static ?array $cache = null;

    public static function fields(): array
    {
        return array_keys(self::DEFAULTS);
    }

    /** about.vision_en, about.vision_si, ... */
    public static function keys(): array
    {
        $keys = [];
        foreach (self::fields() as $field) {
            foreach (Languages::codes() as $lang) {
                $keys[] = "about.{$field}_{$lang}";
            }
        }

        return $keys;
    }

    /** Saved values: ['vision_en' => ..., 'mission_si' => ...] (null when not saved). */
    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            foreach (SiteSetting::many(self::keys()) as $key => $value) {
                self::$cache[substr($key, strlen('about.'))] = $value;
            }
        }

        return self::$cache;
    }

    /** Values for the admin form: saved text, or the original wording in that language. */
    public static function forForm(): array
    {
        $values = [];
        foreach (self::fields() as $field) {
            foreach (Languages::codes() as $lang) {
                $values["{$field}_{$lang}"] = self::all()["{$field}_{$lang}"] ?? self::original($field, $lang);
            }
        }

        return $values;
    }

    public static function save(array $data): void
    {
        $values = [];
        foreach (self::keys() as $key) {
            $values[$key] = $data[substr($key, strlen('about.'))] ?? null;
        }

        SiteSetting::putMany($values);
        self::$cache = null;
    }

    /** Text in the visitor's language: saved text → saved English → original wording. */
    public static function text(string $field, ?string $lang = null): ?string
    {
        $lang ??= Languages::current();
        $all = self::all();

        return $all["{$field}_{$lang}"] ?: ($all["{$field}_en"] ?: self::original($field, $lang));
    }

    /** Mission points as a list (one per line). */
    public static function missionPoints(?string $lang = null): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) self::text('mission_points', $lang)))));
    }

    private static function original(string $field, string $lang): string
    {
        if ($field === 'mission_points') {
            return implode("\n", array_map(
                fn ($line) => __($line, [], $lang),
                explode("\n", self::DEFAULTS['mission_points'])
            ));
        }

        return __(self::DEFAULTS[$field], [], $lang);
    }
}
