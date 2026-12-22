<?php

namespace Database\Seeders;


use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;



class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Library Owner',
            'phone' => '0900000000',
            'password' => Hash::make('12345678'),
            'role' => 'owner',
        ]);

        $novel = Category::create(['name' => 'Novel']);
        $science = Category::create(['name' => 'Science']);
        $history = Category::create(['name' => 'History']);

        Book::create([
            'name' => 'The Great Gatsby',
            'category_id' => $novel->id,
            'author' => 'F. Scott Fitzgerald',
            'quantity' => 5,
            'price' => 10,
            'description' => 'A story of wealth, love and the American Dream in the 1920s.',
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
            'description' => 'An introduction to cosmology, black holes and the Big Bang.',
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
