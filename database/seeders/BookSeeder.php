<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Create sample students with sample book listings.
     */
    public function run(): void
    {
        // Don't add sample books twice
        if (Book::exists()) {
            return;
        }

        $students = User::factory()->count(3)->create();

        foreach ($students as $student) {
            Book::factory()->count(4)->for($student)->create();
        }
    }
}