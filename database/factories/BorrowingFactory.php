<?php

namespace Database\Factories;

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
            'book_id' => \App\Models\Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->numerify('####-####'),
            'borrowed_at' => now(),
            'due_date' => now()->addDays(7),
            'returned_at' => null,
        ];
    }
}
