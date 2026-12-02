<?php

namespace Database\Seeders;

use App\Models\CoreValue;
use Database\Factories\DemoText;
use Illuminate\Database\Seeder;

/**
 * Starter "Our Values" for About Us → Overview (Integrity, Transparency, Accountability,
 * Citizen-Centred Service, Teamwork, Efficiency) in English, Sinhala and Tamil.
 *
 * Run with:  php artisan db:seed --class=CoreValueSeeder
 * Adds them only when there are no values yet, so it never overwrites the admin's changes.
 * Edit or delete them afterwards in Admin → Vision, Mission & Values.
 */
class CoreValueSeeder extends Seeder
{
    public function run(): void
    {
        if (CoreValue::exists()) {
            $this->command?->info('Values already exist – none added.');

            return;
        }

        foreach (array_keys(DemoText::VALUES) as $i) {
            CoreValue::factory()->value($i)->create();
        }

        $this->command?->info('Added ' . count(DemoText::VALUES) . ' values.');
    }
}
