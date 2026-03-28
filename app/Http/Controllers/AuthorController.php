<?php

namespace App\Http\Controllers;

use App\Http\Resources\AuthorResource;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class AuthorController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return AuthorResource::collection(Author::all());
    }

    public function show(Author $author): AuthorResource
    {
        return new AuthorResource($author);
    }

    public function store(Request $request): JsonResponse
    {
        $author = Author::create($request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
        ]));

        return (new AuthorResource($author))->response()->setStatusCode(201);
    }

    public function update(Request $request, Author $author): AuthorResource
    {
        $author->update($request->validate([
            'name' => 'sometimes|string|max:255',
            'bio' => 'nullable|string',
        ]));

        return new AuthorResource($author->fresh());
    }

    public function destroy(Author $author): Response
    {
        $author->delete();

        return response()->noContent();
    }
}
