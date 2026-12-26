<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $novel = Category::where('name', 'Novel')->first();
        $science = Category::where('name', 'Science')->first();
        $history = Category::where('name', 'History')->first();

        Book::create([
            'name' => 'The Great Gatsby',
            'category_id' => $novel->id,
            'author' => 'F. Scott Fitzgerald',
            'quantity' => 5,
            'price' => 10,
            'description' => 'A story of wealth, love and the American Dream.',
        ]);

        Book::create([
            'name' => '1984',
            'category_id' => $novel->id,
            'author' => 'George Orwell',
            'quantity' => 4,
            'price' => 9,
            'description' => 'A dystopian novel about surveillance and control.',
        ]);

        Book::create([
            'name' => 'A Brief History of Time',
            'category_id' => $science->id,
            'author' => 'Stephen Hawking',
            'quantity' => 3,
            'price' => 12,
            'description' => 'An introduction to cosmology and black holes.',
        ]);

        Book::create([
            'name' => 'Sapiens',
            'category_id' => $history->id,
            'author' => 'Yuval Noah Harari',
            'quantity' => 6,
            'price' => 14,
        ]);
    }
}
