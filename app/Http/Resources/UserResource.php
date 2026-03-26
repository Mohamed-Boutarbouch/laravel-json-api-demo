<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class UserResource extends JsonApiResource
{
    /**
     * The resource's attributes.
     */
    public $attributes = [
        'name',
        'email',
        'created_at',
    ];

    /**
     * The resource's relationships.
     */
    public $relationships = [
        'borrowRecords',
        'reviews',
    ];
}
