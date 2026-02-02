<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Author;
use App\Models\News;
use App\Models\Post;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $authors = Author::factory(7)->create();


        $categories = Category::factory(7)->create();


        for ($i = 0; $i < 100; $i++) {
            $title = fake()->sentence();

            News::create([
                'title' => $title,
                'slug' => Str::slug($title) . '-' . $i,
                'image' => "images/$i.jpg",
                'content' => fake()->paragraph(15),
                'category_id' => $categories->random()->id,
                'author_id' => $authors->random()->id,
            ]);
            
            Post::factory(60)->create();
        }
    }
}
