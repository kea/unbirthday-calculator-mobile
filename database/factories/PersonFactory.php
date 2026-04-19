<?php

namespace Database\Factories;

use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Person>
 */
class PersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    /** @var list<string> */
    private const EMOJIS = ['🎂', '🎈', '🎉', '🎊', '🧁', '🍰', '🎁', '🌟', '⭐', '🦄', '🐱', '🐶', '🦊', '🐼', '🐸', '🌈', '🔥', '💎', '🍀', '🎵'];

    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'birth_date' => fake()->dateTimeBetween('-80 years', '-1 year'),
            'emoji' => fake()->randomElement(self::EMOJIS),
        ];
    }
}
