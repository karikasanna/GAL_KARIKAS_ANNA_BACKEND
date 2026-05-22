<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kategoria_id' => Category::all()->random()->id,
            'esemeny_nev' =>fake()->words(3),
            'leiras'=>fake()->sentence(5),
            'datum'=>fake()->dateTime(),
            'resztvevok'=>fake()->numberBetween(10, 100),
            'ar'=>fake()->numberBetween(5000, 15000),
            'kepUrl'=>fake()->word(),


        ];
    }
}
