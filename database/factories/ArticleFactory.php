<?php

namespace Database\Factories;

use App\Models\Article;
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
        return [
            'img' => fake()->sentence(),
            'title' => fake()->sentence(7 , false),
            'slug' => Str::slug(fake()->sentence()),
            'body' => fake()->paragraph(),
            'autor' => fake()->name(),
            'category' => fake()->sentence(1 , false),
            'status' => fake()->randomElement($array = ['draft','public'])
    ];}
}
