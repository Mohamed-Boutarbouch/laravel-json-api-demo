<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class BorrowRecordResource extends JsonApiResource
{
    public function toAttributes(Request $request): array
    {
        return [
            // status is a BorrowStatus enum — ->value gives the raw string,
            // ->label() gives the human-readable version.
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'due_date' => $this->due_date?->toDateString(),
            'borrowed_at' => $this->borrowed_at,
            'returned_at' => $this->returned_at,
            // is_overdue is a computed accessor on the model
            'is_overdue' => $this->is_overdue,
        ];
    }

    // Both sides of the borrow: who borrowed, and what was borrowed.
    public $relationships = [
        'user' => UserResource::class,
        'book' => BookResource::class,
    ];

    // toMeta() — surface the enum label as meta alongside the raw status value.
    public function toMeta(Request $request): array
    {
        return [
            'overdue_warning' => $this->is_overdue
                ? 'This item is overdue. Please return it as soon as possible.'
                : null,
        ];
    }
}
