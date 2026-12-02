<?php

namespace Database\Factories;

use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Demo News items (and Announcements with ->announcement()) in English, Sinhala and Tamil.
 *
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        $district = $this->faker->randomElement(DemoText::DISTRICTS);
        $template = $this->faker->randomElement(DemoText::NEWS_TITLES);
        $excerpt = DemoText::NEWS_EXCERPT;

        return ['category' => News::NEWS]
            + DemoText::fill('title', $template, $district, $this->faker->numberBetween(120, 2400))
            + DemoText::each('excerpt', $excerpt)
            + [
                'body_en' => '<p>' . $excerpt['en'] . '</p><p>' . implode('</p><p>', $this->faker->paragraphs(2)) . '</p>',
                'body_si' => '<p>' . $excerpt['si'] . '</p>',
                'body_ta' => '<p>' . $excerpt['ta'] . '</p>',
                'published_at' => $this->faker->dateTimeBetween('-60 days', 'now'),
                'is_published' => true,
            ];
    }

    /** An important notice, e.g. a Section 13 public inquiry. */
    public function announcement(): static
    {
        return $this->state(function () {
            $district = $this->faker->randomElement(DemoText::DISTRICTS);
            $excerpt = DemoText::ANNOUNCEMENT_EXCERPT;

            return ['category' => News::ANNOUNCEMENT]
                + DemoText::fill('title', $this->faker->randomElement(DemoText::ANNOUNCEMENT_TITLES), $district)
                + DemoText::each('excerpt', $excerpt)
                + [
                    'body_en' => '<p>' . $excerpt['en'] . '</p>',
                    'body_si' => '<p>' . $excerpt['si'] . '</p>',
                    'body_ta' => '<p>' . $excerpt['ta'] . '</p>',
                    'published_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
                ];
        });
    }
}
