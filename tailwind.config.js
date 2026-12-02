import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/*
|--------------------------------------------------------------------------
| Theme tokens – Department of Land Title Settlement
|--------------------------------------------------------------------------
| To change the theme colour, edit the `primary` (and if needed `accent`)
| values below, run `npm run build` (writes public/css/theme.css) and commit
| public/css/theme.css – the server does not build anything. Blade files only use token names
| such as `bg-primary`, `text-primary-dark`, `bg-tile-teal` – never hex codes.
|
| Contrast notes (WCAG AA, 4.5:1 for body text):
|   primary #556B2F on white ............ 5.9:1  ✔ (text + white-on-primary)
|   primary-dark #3F5122 on white ....... 8.6:1  ✔
|   ink #1F2937 on page #F9FAF5 ......... 14:1   ✔
|   muted #6B7280 on page #F9FAF5 ....... 4.6:1  ✔
|   accent #C9A227 – use with `text-ink` (6.3:1), NOT with white text (2.4:1)
|   tile colours – used for icon circles, borders and 10% tints; text on
|   tiles stays `text-ink`, so contrast never depends on the tile colour.
*/
export default {
    content: [
        './resources/views/**/*.blade.php',
        './public/js/theme.js',
        './config/service-tiles.php',
        './app/View/**/*.php',
    ],

    // The legacy stylesheet (public/css/app.css) defines its own `.container`.
    // Use the `.shell` class (resources/css/app.css) for page width instead.
    corePlugins: {
        container: false,
    },

    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#556B2F',
                    dark: '#3F5122',
                    light: '#A3B86C',
                    tint: '#F1F4E6',
                },
                accent: {
                    DEFAULT: '#C9A227',
                    dark: '#A07D1C',
                    tint: '#FBF5E1',
                },
                ink: '#1F2937',
                muted: '#6B7280',
                page: '#F9FAF5',
                line: '#E5E7EB',
                // Form errors / validation (6.3:1 on white; tile terracotta is too light for small text)
                danger: '#A63D2A',
                tile: {
                    teal: '#2A9D8F',
                    amber: '#E9A23B',
                    terracotta: '#C8553D',
                    slate: '#457B9D',
                    plum: '#7B4B94',
                    leaf: '#6A994E',
                },
            },
            fontFamily: {
                sans: ['Figtree', 'Noto Sans Sinhala', 'Noto Sans Tamil', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                // Never below 14px for readable text
                sm: ['0.875rem', { lineHeight: '1.375rem' }],
                base: ['1rem', { lineHeight: '1.625rem' }],
            },
            maxWidth: {
                shell: '80rem',
            },
            boxShadow: {
                soft: '0 1px 2px rgb(31 41 55 / 0.04), 0 4px 16px rgb(31 41 55 / 0.06)',
                lift: '0 2px 4px rgb(31 41 55 / 0.06), 0 12px 32px rgb(31 41 55 / 0.12)',
            },
            minHeight: {
                touch: '2.75rem',
            },
            minWidth: {
                touch: '2.75rem',
            },
        },
    },

    plugins: [
        forms({ strategy: 'class' }),
    ],
};
