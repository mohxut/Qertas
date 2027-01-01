<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    public function store(StoreBookRequest $request)
    {
        $book = Book::create($request->validated());

        return response()->json([
            'message' => 'Book added successfully',
            'book' => $book->load('category'),
        ], 201);
    }

    public function booksByCategory(Category $category)
{
    $books = $category->books()
        ->where('quantity', '>', 0)
        ->get();

    return response()->json([
        'category' => $category->name,
        'books' => $books
    ]);
}
}
