<?php

namespace Database\Seeders;

use App\Models\User;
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
        $books = \App\Models\Book::factory(15)->create();

        // 4 returned
        \App\Models\Borrowing::factory(4)->create([
            'book_id' => fn () => $books->random()->id,
            'borrowed_at' => now()->subDays(20),
            'due_date' => now()->subDays(10),
            'returned_at' => now()->subDays(12),
        ]);

        // 3 overdue (not returned, due date passed)
        \App\Models\Borrowing::factory(3)->create([
            'book_id' => fn () => $books->random()->id,
            'borrowed_at' => now()->subDays(15),
            'due_date' => now()->subDays(5),
            'returned_at' => null,
        ]);

        // 3 currently borrowed (not due yet)
        \App\Models\Borrowing::factory(3)->create([
            'book_id' => fn () => $books->random()->id,
            'due_date' => now()->addDays(7),
            'returned_at' => null,
        ]);
    }
}
