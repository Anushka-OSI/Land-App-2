<?php

namespace Database\Factories;

use App\Models\Download;
use App\Models\DownloadCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Demo documents for the Downloads page. Names in English / Sinhala / Tamil (DemoText::DOWNLOAD_TITLES);
 * when created, a small placeholder PDF is written to the private disk (storage/app/downloads).
 *
 *   Download::factory()->for($category, 'category')->count(3)->create();
 *
 * @extends Factory<Download>
 */
class DownloadFactory extends Factory
{
    protected $model = Download::class;

    public function definition(): array
    {
        $template = $this->faker->randomElement(DemoText::DOWNLOAD_TITLES);
        $district = $this->faker->randomElement(DemoText::DISTRICTS);
        $number = $this->faker->numberBetween(1, 40);
        $title = DemoText::fill('title', $template, $district, $number);

        return [
            'download_category_id' => DownloadCategory::factory(),
            'title' => $title['title_en'],
            'title_si' => $title['title_si'],
            'title_ta' => $title['title_ta'],
            'language' => null,
            'path' => Download::FOLDER . '/demo-' . Str::uuid() . '.pdf',
            'original_name' => Str::slug($title['title_en']) . '.pdf',
            'extension' => 'pdf',
            'size' => 0,
            'sort_order' => $this->faker->numberBetween(1, 10) * 10,
            'is_published' => true,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    public function configure(): static
    {
        // Write the placeholder PDF and record its real size
        return $this->afterCreating(function (Download $download) {
            $disk = Storage::disk(Download::DISK);
            if (! $disk->exists($download->path)) {
                $disk->put($download->path, DemoText::pdf($download->title));
            }
            $download->forceFill(['size' => $disk->size($download->path)])->saveQuietly();
        });
    }
}
