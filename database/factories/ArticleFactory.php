<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'slug' => fake()->unique()->slug(4),
            'excerpt' => fake()->sentence(10),
            'content' => fake()->paragraphs(5, true),
            'cover_path' => null,
            'is_published' => true,
            'author_id' => User::factory()->staff(),
        ];
    }
}
