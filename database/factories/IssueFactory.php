<?php

namespace Database\Factories;

use App\Models\Issue;
use App\Models\Volume;
use Illuminate\Database\Eloquent\Factories\Factory;

class IssueFactory extends Factory
{
    protected $model = Issue::class;

    public function definition(): array
    {
        return [
            'volume_id' => Volume::factory(),
            'issue_number' => $this->faker->numberBetween(1, 4),
            'publication_date' => $this->faker->date(),
            'is_current' => false,
        ];
    }
}
