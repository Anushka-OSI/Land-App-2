<?php

namespace Database\Seeders;

use App\Models\DownloadCategory;
use Database\Factories\DemoText;
use Illuminate\Database\Seeder;

/**
 * Starter Downloads categories in English, Sinhala and Tamil – no documents:
 *   Circulars, Formats, Annual Reports, Progress Reports, Procurement, and HR Management with the
 *   sub-categories Training Plans, Achievements, Progress Plans and Procurement Plans.
 *
 * Run with:  php artisan db:seed --class=DownloadCategorySeeder
 * Adds them only when there are no categories yet. A category shows on the website once it has a document;
 * edit them in Admin → Downloads → Categories.
 */
class DownloadCategorySeeder extends Seeder
{
    public function run(): void
    {
        if (DownloadCategory::exists()) {
            $this->command?->info('Download categories already exist – none added.');

            return;
        }

        foreach (DemoText::DOWNLOAD_CATEGORIES as $i => $starter) {
            $main = DownloadCategory::factory()->category($i)->create();

            foreach (array_keys($starter['children'] ?? []) as $j) {
                DownloadCategory::factory()->subcategory($i, $j)->for($main, 'parent')->create(['color' => $main->color]);
            }
        }

        $this->command?->info('Added ' . DownloadCategory::count() . ' download categories (including sub-categories).');
    }
}
