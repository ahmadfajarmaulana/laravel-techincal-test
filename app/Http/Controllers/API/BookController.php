<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Book::query()->paginate(10)
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'published_year' => 'required|digits:4|integer',
        ]);

        $book = Book::create($request->only(['title', 'author', 'published_year']));

        return response()->json([
            'success' => true,
            'data' => $book
        ], 201);
    }

    public function show($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Book not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $book]);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Book not found'], 404);
        }

        $request->validate([
            'title' => 'sometimes|required|string',
            'author' => 'sometimes|required|string',
            'published_year' => 'sometimes|required|digits:4|integer',
        ]);

        $book->update($request->only(['title', 'author', 'published_year']));

        return response()->json(['success' => true, 'data' => $book]);
    }

    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Book not found'], 404);
        }

        $book->delete();

        return response()->json(['success' => true, 'message' => 'Book deleted']);
    }
}
