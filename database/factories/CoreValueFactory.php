<?php

namespace Database\Factories;

use App\Models\CoreValue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Values for "Our Values" on About Us → Overview, in English / Sinhala / Tamil (DemoText::VALUES).
 * English is stored in `title` / `description`, the translations in `_si` / `_ta`.
 *
 *   CoreValue::factory()->create();            // a random starter value
 *   CoreValue::factory()->value(0)->create();  // Integrity, display order 10
 *   CoreValue::factory()->hidden()->create();  // not shown on the website
 *
 * @extends Factory<CoreValue>
 */
class CoreValueFactory extends Factory
{
    protected $model = CoreValue::class;

    public function definition(): array
    {
        return self::attributes($this->faker->randomElement(DemoText::VALUES)) + [
            'sort_order' => $this->faker->numberBetween(1, 10) * 10,
            'is_published' => true,
        ];
    }

    /** One of the starter values by position (0 = Integrity … 5 = Efficiency), in that display order. */
    public function value(int $index): static
    {
        $value = DemoText::VALUES[$index % count(DemoText::VALUES)];

        return $this->state(fn () => self::attributes($value) + ['sort_order' => ($index + 1) * 10]);
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    private static function attributes(array $value): array
    {
        return [
            'title' => $value['title']['en'],
            'title_si' => $value['title']['si'],
            'title_ta' => $value['title']['ta'],
            'description' => $value['description']['en'],
            'description_si' => $value['description']['si'],
            'description_ta' => $value['description']['ta'],
            'icon' => $value['icon'],
        ];
    }
}
