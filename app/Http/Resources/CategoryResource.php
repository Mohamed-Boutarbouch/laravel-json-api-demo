<?php

namespace App\Http\Resources;

// use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class CategoryResource extends JsonApiResource
{
    // Simple $attributes array — the fastest way to expose model fields.
    // JSON:API will read these directly off the Eloquent model.
    /**
     * The resource's attributes.
     */
    public $attributes = [
        'name',
        'slug',
        'description',
        'created_at',
    ];

    // One-to-many: a category has many books.
    // Listing a relationship name as a string lets Laravel auto-resolve
    // the resource class (BookResource) from the relationship name.
    /**
     * The resource's relationships.
     */
    public $relationships = [
        'books',
    ];
}
