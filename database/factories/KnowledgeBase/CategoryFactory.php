<?php

namespace Database\Factories\KnowledgeBase;

use App\Models\KnowledgeBase\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $random_category_name = implode(' ', fake()->words(3));

        return [
            'name' => Str::title($random_category_name),
            'slug' => Str::slug($random_category_name, '-'),
        ];
    }
}
