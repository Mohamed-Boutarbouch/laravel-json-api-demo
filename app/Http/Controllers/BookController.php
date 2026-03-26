<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Response;

class BookController extends Controller
{
    public function index(): ResourceCollection
    {
        return BookResource::collection(Book::all());
    }

    public function show(Book $book): BookResource
    {
        return new BookResource($book);
    }

    public function store(Request $request): BookResource
    {
        $data = $request->validate([
            'category_id' => 'required|uuid|exists:categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:books,slug',
            'is_available' => 'boolean',
            'metadata' => 'nullable|array',
            'published_at' => 'nullable|date',
        ]);

        $book = Book::create($data);

        // Optionally sync authors at creation
        if ($request->has('author_ids')) {
            $book->authors()->sync($request->validated('author_ids', []));
        }

        return new BookResource($book);
    }

    public function update(Request $request, Book $book): BookResource
    {
        $book->update($request->validate([
            'title' => 'sometimes|string|max:255',
            'is_available' => 'boolean',
            'metadata' => 'nullable|array',
            'published_at' => 'nullable|date',
        ]));

        return new BookResource($book);
    }

    public function destroy(Book $book): Response
    {
        $book->delete();

        return response()->noContent();
    }
}
