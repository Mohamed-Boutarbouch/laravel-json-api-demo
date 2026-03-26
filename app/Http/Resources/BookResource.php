<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class BookResource extends JsonApiResource
{
    // toAttributes() gives full control — useful when you need computed
    // values or want to shape the output beyond raw model fields.
    public function toAttributes(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,        // accessor — derived from title
            'is_available' => $this->is_available, // cast to bool
            'published_at' => $this->published_at?->toDateString(),
            'metadata' => $this->metadata,    // cast from JSON column to array
            'created_at' => $this->created_at,
        ];
    }

    // Mixed style: explicit class for 'category' (so we control the resource),
    // string shorthand for the rest (Laravel auto-resolves the resource class).
    public $relationships = [
        'category' => CategoryResource::class, // belongsTo  — one-to-many inverse
        'authors',                              // belongsToMany
        'reviews',                              // hasMany
        'borrowRecords',                        // hasMany
    ];

    // toType() override — the JSON:API "type" field in the response.
    // Default would be "books" (from class name), which is fine here,
    // but this shows how to customise it (e.g. "library-books").
    public function toType(Request $request): string
    {
        return 'books';
    }

    // toId() override — use UUID as the resource ID (already the PK,
    // but explicit for clarity).
    public function toId(Request $request): string
    {
        return (string) $this->id;
    }

    // toLinks() — adds a "self" link to every book resource object.
    public function toLinks(Request $request): array
    {
        return [
            'self' => route('api.books.show', $this->resource),
        ];
    }

    // toMeta() — non-attribute data that doesn't belong in "attributes".
    public function toMeta(Request $request): array
    {
        return [
            'author_count' => $this->whenLoaded('authors', fn () => $this->authors->count(), 0),
        ];
    }
}
