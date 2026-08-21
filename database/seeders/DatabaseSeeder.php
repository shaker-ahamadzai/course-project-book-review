<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ModelName::factory(NumberOfInstancesToCreate)->create()

        Book::factory(33)->create()->each(function ($book) {
            $countReviews = random_int(5, 33);
            Review::factory(['book_id' => $book->id])
                ->count($countReviews)
                ->good()
                ->for($book)
                ->create();
        });

        Book::factory(34)->create()->each(function ($book) {
            $countReviews = random_int(5, 33);
            Review::factory(['book_id' => $book->id])
                ->count($countReviews)
                ->average()
                ->for($book)
                ->create();
        });

        Book::factory(33)->create()->each(function ($book) {
            $countReviews = random_int(5, 33);
            Review::factory(["book_id" => $book->id])
                ->count($countReviews)
                ->bad()
                ->for($book)
                ->create();
        });
    }
}
