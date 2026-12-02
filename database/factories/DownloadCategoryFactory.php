<?php

namespace Database\Factories;

use App\Models\DownloadCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Downloads page categories in English / Sinhala / Tamil (DemoText::DOWNLOAD_CATEGORIES).
 *
 *   DownloadCategory::factory()->create();               // a random starter category
 *   DownloadCategory::factory()->category(0)->create();  // Circulars, display order 10
 *   DownloadCategory::factory()->subcategory(5, 0)->for($hr, 'parent')->create();  // HR Management → Training Plans
 *
 * @extends Factory<DownloadCategory>
 */
class DownloadCategoryFactory extends Factory
{
    protected $model = DownloadCategory::class;

    public function definition(): array
    {
        return self::attributes($this->faker->randomElement(DemoText::DOWNLOAD_CATEGORIES)) + [
            'sort_order' => $this->faker->numberBetween(1, 10) * 10,
            'is_published' => true,
        ];
    }

    /** One of the starter categories by position (0 = Circulars … 5 = HR Management). */
    public function category(int $index): static
    {
        $category = DemoText::DOWNLOAD_CATEGORIES[$index % count(DemoText::DOWNLOAD_CATEGORIES)];

        return $this->state(fn () => self::attributes($category) + ['sort_order' => ($index + 1) * 10]);
    }

    /** A starter sub-category: DOWNLOAD_CATEGORIES[$category]['children'][$index] (set the parent with ->for($main, 'parent')). */
    public function subcategory(int $category, int $index): static
    {
        $sub = DemoText::DOWNLOAD_CATEGORIES[$category]['children'][$index];

        return $this->state(fn () => [
            'title' => $sub['title']['en'],
            'title_si' => $sub['title']['si'],
            'title_ta' => $sub['title']['ta'],
            'subtitle' => null, 'subtitle_si' => null, 'subtitle_ta' => null,
            'icon' => $sub['icon'],
            'sort_order' => ($index + 1) * 10,
        ]);
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    private static function attributes(array $category): array
    {
        return [
            'title' => $category['title']['en'],
            'title_si' => $category['title']['si'],
            'title_ta' => $category['title']['ta'],
            'subtitle' => $category['subtitle']['en'],
            'subtitle_si' => $category['subtitle']['si'],
            'subtitle_ta' => $category['subtitle']['ta'],
            'icon' => $category['icon'],
            'color' => $category['color'],
        ];
    }
}
