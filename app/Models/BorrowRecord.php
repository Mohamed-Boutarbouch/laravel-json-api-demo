<?php

namespace App\Models;

use App\Enums\BorrowStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowRecord extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'book_id',
        'status',
        'due_date',
        'borrowed_at',
        'returned_at',
    ];

    // ── Casts ─────────────────────────────────────────────────
    // status     → BorrowStatus enum  (PHP 8.1 backed enum cast)
    // due_date   → date               (Carbon, date only)
    // borrowed_at / returned_at → datetime
    protected $casts = [
        'status' => BorrowStatus::class,
        'due_date' => 'date',
        'borrowed_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    // ── Accessor ──────────────────────────────────────────────
    // Computed: true when past due and not yet returned.
    // Used in the JSON:API resource's toMeta() and toAttributes().
    protected function isOverdue(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->due_date !== null
                && $this->due_date->isPast()
                && $this->status !== BorrowStatus::Returned,
        );
    }

    // ── Relationships ─────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
