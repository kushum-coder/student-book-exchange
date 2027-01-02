<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Real books with real ISBNs (useful later for the Google Books API)
        $books = [
            ['Clean Code', 'Robert C. Martin', '9780132350884'],
            ['Introduction to Algorithms', 'Thomas H. Cormen', '9780262033848'],
            ['The Pragmatic Programmer', 'David Thomas, Andrew Hunt', '9780135957059'],
            ['Head First Java', 'Kathy Sierra, Bert Bates', '9780596009205'],
            ['Database System Concepts', 'Abraham Silberschatz', '9780078022159'],
            ['Computer Networking: A Top-Down Approach', 'James Kurose, Keith Ross', '9780133594140'],
            ['Artificial Intelligence: A Modern Approach', 'Stuart Russell, Peter Norvig', '9780136042594'],
            ['Design Patterns', 'Erich Gamma et al.', '9780201633610'],
            ['JavaScript: The Good Parts', 'Douglas Crockford', '9780596517748'],
            ['Eloquent JavaScript', 'Marijn Haverbeke', '9781593279509'],
            ["Don't Make Me Think", 'Steve Krug', '9780321965516'],
        ];

        [$title, $author, $isbn] = fake()->randomElement($books);

        $type = fake()->randomElement(array_keys(Book::LISTING_TYPES));

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'author' => $author,
            'isbn' => $isbn,
            'condition' => fake()->randomElement(array_keys(Book::CONDITIONS)),
            'listing_type' => $type,
            'price' => $type === 'sell' ? fake()->numberBetween(2, 20) * 50 : null,
            'description' => fake()->sentence(12),
            'image' => null,
            'status' => 'available',
        ];
    }
}