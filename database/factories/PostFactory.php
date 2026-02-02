<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6); 
        return[
        'title' => $title,
        'slug' => str($title)->slug(),
        'body' => fake()->paragraphs(5, true), 
        'view_count' => fake()->numberBetween(0, 1000), 
        'author_id' => \App\Models\Author::factory(),
        'category_id' => 1,
        'created_at' => fake()->dateTimeBetween('-1 year', 'now'), 
        ];
    }
}
