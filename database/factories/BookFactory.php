<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Author;
use App\Models\Book;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get a random author or create one if none exists
        $author = Author::inRandomOrder()->first() ?? Author::factory()->create();

        return [
            'title' => $this->faker->sentence(3),
            'isbn' => $this->faker->unique()->isbn13(),
            'description' => $this->faker->paragraph(),
            'author_id' => $author->id,
            'genre' => $this->faker->randomElement(['Fiction', 'Non-fiction', 'Sci-fi', 'Fantasy','Mystery','Romance']),
            'published_date' => $this->faker->date(),
            'total_copies' => $this->faker->numberBetween(1, 50),
            'available_copies' => $this->faker->numberBetween(0, 50),
            'price' => $this->faker->randomFloat(2, 5, 200),
            'cover_image' => $this->faker->imageUrl(200, 300, 'books', true,'Book Cover'),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
