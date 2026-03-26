<?php

namespace App\Http\Controllers;

use App\Http\Resources\AuthorResource;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Response;

class AuthorController extends Controller
{
    public function index(): ResourceCollection
    {
        return AuthorResource::collection(Author::all());
    }

    public function show(Author $author): AuthorResource
    {
        return new AuthorResource($author);
    }

    public function store(Request $request): AuthorResource
    {
        return new AuthorResource(Author::create($request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
        ])));
    }

    public function destroy(Author $author): Response
    {
        $author->delete();

        return response()->noContent();
    }
}
