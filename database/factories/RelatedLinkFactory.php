<?php

namespace Database\Factories;

use App\Models\RelatedLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Footer "Related Government Organizations" in English / Sinhala / Tamil (DemoText::RELATED_LINKS).
 *
 *   RelatedLink::factory()->create();                   // a random starter organization
 *   RelatedLink::factory()->organization(0)->create();  // Survey Department, display order 10
 *
 * @extends Factory<RelatedLink>
 */
class RelatedLinkFactory extends Factory
{
    protected $model = RelatedLink::class;

    public function definition(): array
    {
        return self::attributes($this->faker->randomElement(DemoText::RELATED_LINKS)) + [
            'sort_order' => $this->faker->numberBetween(1, 10) * 10,
            'is_published' => true,
        ];
    }

    /** One of the starter organizations by position. */
    public function organization(int $index): static
    {
        $link = DemoText::RELATED_LINKS[$index % count(DemoText::RELATED_LINKS)];

        return $this->state(fn () => self::attributes($link) + ['sort_order' => ($index + 1) * 10]);
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    private static function attributes(array $link): array
    {
        return [
            'name' => $link['name']['en'],
            'name_si' => $link['name']['si'],
            'name_ta' => $link['name']['ta'],
            'url' => $link['url'],
        ];
    }
}
