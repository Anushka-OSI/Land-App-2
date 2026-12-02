<?php

namespace Database\Seeders;

use App\Models\Download;
use App\Models\DownloadCategory;
use App\Models\Event;
use App\Models\Minister;
use App\Models\News;
use Database\Factories\DemoText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Demo content for local development and design reviews – NOT for the live site:
 *   4 ministers (with placeholder photos), 6 values, 3 related organizations, the download categories with 3 demo PDFs in each (sub-categories included), 6 news items, 5 announcements, 5 events (with photos).
 *
 * Run with:  php artisan db:seed --class=DemoContentSeeder
 * It is not part of DatabaseSeeder, refuses to run in production, adds ministers only when
 * there are none yet, and adds new news / announcements / events every time it runs.
 * Placeholder images are SVG files in storage/app/public/demo (no image library needed).
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('DemoContentSeeder skipped: it never runs in production.');

            return;
        }

        $disk = Storage::disk('public');
        $disk->makeDirectory('demo');

        // Our Ministers – top to bottom: Minister, Deputy Minister, Secretary, Commissioner General
        if (Minister::count() === 0) {
            foreach (range(0, Minister::HOMEPAGE_LIMIT - 1) as $i) {
                $path = "demo/minister-{$i}.svg";
                $disk->put($path, $this->portraitSvg($i));
                Minister::factory()->designation($i)->create(['photo' => $path]);
            }
        } else {
            $this->command?->info('Ministers already exist – none added.');
        }

        // Our Values on About Us → Overview (only when there are none yet)
        $this->call(CoreValueSeeder::class);

        // Footer: related government organizations (only when there are none yet)
        $this->call(RelatedLinkSeeder::class);

        // Downloads: starter categories, and 3 demo PDFs in each (only when there are no documents yet)
        $this->call(DownloadCategorySeeder::class);
        if (! Download::exists()) {
            // documents go in the sub-categories of HR Management, not in HR Management itself
            DownloadCategory::doesntHave('children')->get()->each(fn (DownloadCategory $category) => Download::factory()->count(3)->for($category, 'category')->create());
        } else {
            $this->command?->info('Downloads already exist – none added.');
        }

        News::factory()->count(6)->create();
        News::factory()->count(5)->announcement()->create();

        Event::factory()->count(5)->create()->each(function (Event $event, int $i) use ($disk) {
            // Event photos belong to one language: add one per language
            foreach (['en', 'si', 'ta'] as $lang) {
                $path = "demo/event-{$event->id}-{$lang}.svg";
                $disk->put($path, $this->landscapeSvg($event->id + $i));
                $event->images()->create(['language' => $lang, 'path' => $path, 'sort_order' => 0]);
            }
        });

        $this->command?->info('Demo content added: ministers, 6 news, 5 announcements, 5 events.');
    }

    /** A simple portrait placeholder (head-and-shoulders silhouette) in the site's olive tones. */
    private function portraitSvg(int $seed): string
    {
        $backgrounds = ['#556B2F', '#3F5122', '#6A994E', '#457B9D'];
        $bg = $backgrounds[$seed % count($backgrounds)];

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="400" height="400">
  <rect width="400" height="400" fill="{$bg}"/>
  <circle cx="200" cy="160" r="78" fill="#F1F4E6"/>
  <path d="M60 400c0-86 63-140 140-140s140 54 140 140z" fill="#F1F4E6"/>
  <path d="M120 400c10-50 40-78 80-78s70 28 80 78z" fill="#C9A227" opacity=".85"/>
</svg>
SVG;
    }

    /** A simple landscape placeholder (sky, sun, two hills) for event photos. */
    private function landscapeSvg(int $seed): string
    {
        $skies = [['#A3B86C', '#F1F4E6'], ['#457B9D', '#D9E8F1'], ['#E9A23B', '#FBF5E1'], ['#6A994E', '#E7F0DF']];
        [$top, $bottom] = $skies[$seed % count($skies)];
        $sunX = 140 + ($seed * 97) % 520;

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="800" height="500">
  <defs><linearGradient id="s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{$top}"/><stop offset="1" stop-color="{$bottom}"/></linearGradient></defs>
  <rect width="800" height="500" fill="url(#s)"/>
  <circle cx="{$sunX}" cy="140" r="55" fill="#FBF5E1" opacity=".9"/>
  <path d="M0 330 Q200 220 400 320 T800 300 V500 H0z" fill="#6A994E"/>
  <path d="M0 400 Q250 320 500 390 T800 380 V500 H0z" fill="#3F5122"/>
</svg>
SVG;
    }
}
