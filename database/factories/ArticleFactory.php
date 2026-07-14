<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Issue;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        return [
            'issue_id' => Issue::factory(),
            'title' => $this->faker->sentence(6),
            'authors' => $this->faker->name() . ',' . $this->faker->name(),
            'keywords' => implode(',', $this->faker->words(5)),
            'abstract' => '<p>' . $this->faker->paragraph() . '</p>',
            'institution' => $this->faker->company(),
            'is_published' => true,
        ];
    }
}
