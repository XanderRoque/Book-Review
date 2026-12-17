<?php

namespace Database\Factories;

use App\Models\ReviewModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReviewModel>
 */
class ReviewModelFactory extends Factory
{
    protected $model = ReviewModel::class;

    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-2 years');

        return [
            'review' => fake()->paragraph(),
            'rating' => fake()->numberBetween(1, 5),
            'created_at' => $createdAt,
            'updated_at' => fake()->dateTimeBetween($createdAt, 'now'),
        ];
    }

    public function good(): static
    {
        return $this->state(fn () => [
            'rating' => fake()->numberBetween(4, 5),
        ]);
    }

    public function average(): static
    {
        return $this->state(fn () => [
            'rating' => fake()->numberBetween(3, 4),
        ]);
    }

    public function bad(): static
    {
        return $this->state(fn () => [
            'rating' => fake()->numberBetween(1, 2),
        ]);
    }
}
