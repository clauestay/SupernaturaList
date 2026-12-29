<?php

namespace Database\Factories;

use App\Enums\CharacterStatus;
use App\Models\Category;
use App\Models\Character;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Character>
 */
class CharacterFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);
        $title = ucwords($name);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'name' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 9999),
            'excerpt' => fake()->sentence(18),
            'body' => "## Historia\n\n".fake()->paragraph(3)."\n\n## Debilidades\n\n- Sal pura\n- Hierro frío",
            'status' => fake()->randomElement([CharacterStatus::Published, CharacterStatus::Draft]),
            'danger_level' => fake()->randomElement(['Bajo', 'Medio', 'Alto', 'Apocalíptico']),
            'file' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CharacterStatus::Published,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CharacterStatus::Draft,
        ]);
    }
}
