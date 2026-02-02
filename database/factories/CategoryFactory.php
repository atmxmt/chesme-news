<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
public function definition(): array
{
   
    $myCategories = ['Technology', 'Sport', 'Health', 'Politics', 'Education', 'Crime', 'Lifestyle'];

    
    $name = fake()->unique()->randomElement($myCategories);

    return [
        'name' => $name,
        'slug' => str($name)->slug() . '-' . fake()->bothify('??-####'), 
        
    ];
}
}
