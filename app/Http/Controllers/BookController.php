<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Http\Requests\SearchRequest;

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

    public function search(SearchRequest $request)
    {
        $q = $request->validated()['q'];

        $books = Book::with('category')
            ->where('name', 'like', "%$q%")
            ->orWhere('author', 'like', "%$q%")
            ->orWhereHas('category', fn($query) => $query->where('name', 'like', "%$q%"))
            ->get();

        $categories = Category::where('name', 'like', "%$q%")->get(['id', 'name']);

        return response()->json([
            'books' => $books,
            'categories' => $categories,
        ]);
    }

    public function show(Book $book)
    {
        return response()->json([
            'book' => $book->load('category'),
        ]);
    }
    
}
