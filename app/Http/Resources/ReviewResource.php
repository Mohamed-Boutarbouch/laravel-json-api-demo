<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class ReviewResource extends JsonApiResource
{
    /**
     * The resource's attributes.
     */
    public $attributes = [
        'rating',
        'body',
        'created_at',
    ];

    /**
     * The resource's relationships.
     */
    public $relationships = [
        'user' => UserResource::class,
        'book' => BookResource::class,
    ];
}
