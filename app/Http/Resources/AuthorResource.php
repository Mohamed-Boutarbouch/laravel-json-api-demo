<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class AuthorResource extends JsonApiResource
{
    /**
     * The resource's attributes.
     */
    public $attributes = [
        'name',
        'bio',
        'created_at',
    ];

    /**
     * The resource's relationships.
     */
    public $relationships = [
        'books',
    ];
}
