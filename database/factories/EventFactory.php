<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Demo Events in English, Sinhala and Tamil (photos are added by DemoContentSeeder).
 *
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $district = $this->faker->randomElement(DemoText::DISTRICTS);
        $excerpt = DemoText::EVENT_EXCERPT;

        return DemoText::fill('title', $this->faker->randomElement(DemoText::EVENT_TITLES), $district)
            + DemoText::each('excerpt', $excerpt)
            + [
                'body_en' => '<p>' . $excerpt['en'] . '</p><p>' . $this->faker->paragraph() . '</p>',
                'body_si' => '<p>' . $excerpt['si'] . '</p>',
                'body_ta' => '<p>' . $excerpt['ta'] . '</p>',
                'event_date' => $this->faker->dateTimeBetween('-90 days', 'now'),
                'is_published' => true,
            ];
    }
}
