<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        $status = fake()->randomElement(['draft', 'review', 'published']);

        return [
            'author_id' => User::factory()->editor(),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(),
            'body' => implode("\n\n", fake()->paragraphs(5)),
            'category' => fake()->randomElement(['Getting Started', 'Policies', 'Troubleshooting', 'Team Guides']),
            'tags' => fake()->randomElements(['laravel', 'vue', 'inertia', 'docs', 'workflow', 'support'], rand(2, 4)),
            'status' => $status,
            'is_featured' => fake()->boolean(30),
            'published_at' => $status === 'published' ? fake()->dateTimeBetween('-3 months', 'now') : null,
        ];
    }
}
