<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class NewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence();
    return [
        'title' => $title,
        'slug' => str($title)->slug(),
        'content' => fake()->paragraphs(3, true), 
        'author_id' => \App\Models\Author::factory(), 
        'category_id' => \App\Models\Category::factory(), 
    ];
    }
}
