<?php

namespace Database\Seeders;

use App\Models\BookModel;
use App\Models\ReviewModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Generate 33 books with good reviews.
        BookModel::factory(33)->create()->each(function ($book) {
            $numReviews = random_int(5, 30);

            ReviewModel::factory()
                ->count($numReviews)
                ->good()
                ->for($book, 'book')
                ->create();
        });

        // Generate 33 books with average reviews.
        BookModel::factory(33)->create()->each(function ($book) {
            $numReviews = random_int(5, 30);

            ReviewModel::factory()
                ->count($numReviews)
                ->average()
                ->for($book, 'book')
                ->create();
        });

        // Generate 34 books with bad reviews.
        BookModel::factory(34)->create()->each(function ($book) {
            $numReviews = random_int(5, 30);

            ReviewModel::factory()
                ->count($numReviews)
                ->bad()
                ->for($book, 'book')
                ->create();
        });
    }
}
