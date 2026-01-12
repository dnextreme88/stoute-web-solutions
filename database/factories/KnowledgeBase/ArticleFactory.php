<?php

namespace Database\Factories\KnowledgeBase;

use App\Enums\KnowledgeBase\ArticleStatuses;
use App\Models\KnowledgeBase\Article;
use App\Models\KnowledgeBase\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $random_category = Category::inRandomOrder()->first();
        $random_title = implode(' ', fake()->words(fake()->randomDigitNotNull()));

        return [
            'kb_category_id' => $random_category,
            'title' => Str::title($random_title),
            'slug' => Str::slug($random_title, '-'),
            'summary' => fake()->sentences(1, true),
            'content' => fake()->paragraphs(3, true),
            'status' => fake()->boolean(90) ? ArticleStatuses::PUBLISHED : ArticleStatuses::DRAFT,
            'tags' => implode(',', fake()->words(3)),
        ];
    }
}
