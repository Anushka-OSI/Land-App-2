<?php

namespace App\Support;

use App\Models\SiteSetting;

/**
 * Social media profiles shown as icons in the site footer (Admin → Social Media).
 * Stored as site settings social.facebook, social.whatsapp, …
 * Every icon is always shown; an icon becomes a link once its address has been entered.
 */
class SocialLinks
{
    /** network => label, in footer order. */
    public const NETWORKS = [
        'facebook' => 'Facebook',
        'whatsapp' => 'WhatsApp',
        'instagram' => 'Instagram',
        'twitter' => 'X (Twitter)',
    ];

    /** Brand marks (24×24) – Heroicons has none. */
    public const ICONS = [
        'facebook' => '<path fill="currentColor" d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>',
        'whatsapp' => '<path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 004.74 1.21h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0012.04 2zm.01 18.15h-.01a8.23 8.23 0 01-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 01-1.26-4.38c0-4.54 3.7-8.23 8.25-8.23 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 012.41 5.83c0 4.54-3.7 8.22-8.23 8.22zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.13-.17.24-.64.8-.78.97-.14.17-.29.18-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.15.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"/>',
        'instagram' => '<g fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><path d="M17.5 6.5h.01"/></g>',
        'twitter' => '<path fill="currentColor" d="M17.75 3h3.07l-6.7 7.66L22 21h-6.17l-4.83-6.32L5.47 21H2.4l7.17-8.2L2 3h6.33l4.37 5.77L17.75 3zm-1.08 16.17h1.7L7.4 4.73H5.58l11.09 14.44z"/>',
    ];

    private static ?array $cache = null;

    /** Saved addresses: ['facebook' => 'https://…' or null, …]. */
    public static function all(): array
    {
        if (self::$cache === null) {
            $values = SiteSetting::many(array_map(fn ($n) => "social.{$n}", array_keys(self::NETWORKS)));
            self::$cache = [];
            foreach (array_keys(self::NETWORKS) as $network) {
                self::$cache[$network] = $values["social.{$network}"] ?? null;
            }
        }

        return self::$cache;
    }

    public static function save(array $data): void
    {
        $values = [];
        foreach (array_keys(self::NETWORKS) as $network) {
            $values["social.{$network}"] = $data[$network] ?? null;
        }

        SiteSetting::putMany($values);
        self::$cache = null;
    }

    /** The link for a network, or null when it has not been entered yet. */
    public static function url(string $network): ?string
    {
        return self::all()[$network] ?? null ?: null;
    }

    /**
     * Cleans what the admin typed: adds https:// to an address, and turns a WhatsApp phone number
     * ("077 123 4567" or "+94 77 123 4567") into a wa.me chat link.
     */
    public static function normalize(string $network, ?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        if ($network === 'whatsapp' && preg_match('/^[\d\s()+-]+$/', $value)) {
            $digits = preg_replace('/\D/', '', $value);
            if (str_starts_with($digits, '0')) {
                $digits = '94' . substr($digits, 1); // Sri Lankan local number → international
            }

            return 'https://wa.me/' . $digits;
        }

        return preg_match('#^https?://#i', $value) ? $value : 'https://' . $value;
    }
}
