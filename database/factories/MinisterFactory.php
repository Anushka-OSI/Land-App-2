<?php

namespace Database\Factories;

use App\Models\Minister;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Demo people for "Our Ministers". Names are Faker placeholders (not real people);
 * the same name is used in all three languages. Replace them in Admin → Ministers.
 *
 * @extends Factory<Minister>
 */
class MinisterFactory extends Factory
{
    protected $model = Minister::class;

    public function definition(): array
    {
        $designation = $this->faker->randomElement(DemoText::DESIGNATIONS);
        $name = 'Hon. ' . $this->faker->firstName() . ' ' . $this->faker->lastName();

        return [
            'name' => $name,
            'name_si' => $name,
            'name_ta' => $name,
            'designation' => $designation['en'],
            'designation_si' => $designation['si'],
            'designation_ta' => $designation['ta'],
            'photo' => null,
            'sort_order' => 0,
            'is_published' => true,
        ];
    }

    /** One of the four standard designations (0 = Minister … 3 = Commissioner General). */
    public function designation(int $index): static
    {
        $designation = DemoText::DESIGNATIONS[$index % count(DemoText::DESIGNATIONS)];

        return $this->state(fn () => [
            'designation' => $designation['en'],
            'designation_si' => $designation['si'],
            'designation_ta' => $designation['ta'],
            'sort_order' => ($index + 1) * 10,
        ]);
    }
}
