<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'body' => fake()->paragraphs(2, true),
            'published_at' => fake()->dateTimeBetween('-1 month'),
        ];
    }
}
