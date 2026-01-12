<?php

namespace Database\Seeders;

use App\Models\KnowledgeBase\Article;
use App\Models\KnowledgeBase\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Category::factory()->count(5)->create();

        Article::factory(12)
            ->create()
            ->each(function ($article, $index) {
                $random_category = Category::inRandomOrder()->first();

                $article->category()->associate($random_category->id);
            });
    }
}
