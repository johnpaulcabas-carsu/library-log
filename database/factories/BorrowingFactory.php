<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Borrowing>
 */
class BorrowingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'book_id' => Book::inRandomOrder()->first()?->id ?? Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->numerify('2026-####'),
            'borrowed_at' => now()->subDays(5),
            'due_date' => now()->addDays(5),
            'returned_at' => null,
        ];
    }
}