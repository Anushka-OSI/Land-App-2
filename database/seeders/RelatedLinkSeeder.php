<?php

namespace Database\Seeders;

use App\Models\RelatedLink;
use Database\Factories\DemoText;
use Illuminate\Database\Seeder;

/**
 * Starter footer "Related Government Organizations" (Survey Department of Sri Lanka, Ministry of Land
 * Development, Ministry of Agriculture & Lands) in English, Sinhala and Tamil.
 *
 * Run with:  php artisan db:seed --class=RelatedLinkSeeder
 * Adds them only when there are none yet. Check the website addresses and edit them in
 * Admin → Related Organizations.
 */
class RelatedLinkSeeder extends Seeder
{
    public function run(): void
    {
        if (RelatedLink::exists()) {
            $this->command?->info('Related organizations already exist – none added.');

            return;
        }

        foreach (array_keys(DemoText::RELATED_LINKS) as $i) {
            RelatedLink::factory()->organization($i)->create();
        }

        $this->command?->info('Added ' . count(DemoText::RELATED_LINKS) . ' related organizations.');
    }
}
