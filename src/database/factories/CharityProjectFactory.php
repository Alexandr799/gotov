<?php

namespace Database\Factories;

use App\Models\CharityProject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CharityProject>
 */
class CharityProjectFactory extends Factory
{
    protected $model = CharityProject::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'short_description' => '<p>' . fake()->paragraph() . '</p>',
            'status' => 'active',
            'start_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'full_description' => '<p>' . fake()->paragraphs(3, true) . '</p>',
            'total_donations' => 0,
            'sort_order' => fake()->numberBetween(1, 1000),
        ];
    }
}
