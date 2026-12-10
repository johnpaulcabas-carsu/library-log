<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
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
        Book::factory(15)->create();

        // 4 active borrowed records
        Borrowing::factory(4)->create([
            'borrowed_at' => now()->subDays(2),
            'due_date' => now()->addDays(5),
            'returned_at' => null,
        ]);

        // 3 overdue records
        Borrowing::factory(3)->create([
            'borrowed_at' => now()->subDays(10),
            'due_date' => now()->subDays(2),
            'returned_at' => null,
        ]);

        // 3 returned records
        Borrowing::factory(3)->create([
            'borrowed_at' => now()->subDays(8),
            'due_date' => now()->subDays(1),
            'returned_at' => now()->subDays(2),
        ]);
    }
}