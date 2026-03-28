<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\JsonResponse;

class BookController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return BookResource::collection(Book::all());
    }

    public function show(Book $book): BookResource
    {
        return new BookResource($book);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => 'required|uuid|exists:categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:books,slug',
            'is_available' => 'boolean',
            'metadata' => 'nullable|array',
            'published_at' => 'nullable|date',
            // author_ids goes through the pivot table, not the books column
            'author_ids' => 'nullable|array',
            'author_ids.*' => 'uuid|exists:authors,id',
        ]);

        $book = Book::create(Arr::except($data, ['author_ids']));

        if (! empty($data['author_ids'])) {
            $book->authors()->sync($data['author_ids']);
        }

        return (new BookResource($book))->response()->setStatusCode(201);
    }

    public function update(Request $request, Book $book): BookResource
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'is_available' => 'sometimes|boolean',
            'metadata' => 'nullable|array',
            'published_at' => 'nullable|date',
            'author_ids' => 'nullable|array',
            'author_ids.*' => 'uuid|exists:authors,id',
        ]);

        $book->update(Arr::except($data, ['author_ids']));

        if (array_key_exists('author_ids', $data)) {
            $book->authors()->sync($data['author_ids'] ?? []);
        }

        return new BookResource($book->fresh());
    }

    public function destroy(Book $book): Response
    {
        $book->delete();

        return response()->noContent(); // 204
    }
}
