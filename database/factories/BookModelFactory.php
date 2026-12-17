<?php

namespace Database\Factories;

use App\Models\BookModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookModel>
 */
class BookModelFactory extends Factory
{
    protected $model = BookModel::class;

    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-2 years');

        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'created_at' => $createdAt,
            'updated_at' => fake()->dateTimeBetween($createdAt, 'now'),
        ];
    }
}
