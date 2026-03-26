<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class book extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'category_id', 'title', 'slug', 'is_available', 'metadata', 'published_at',
    ];

    // ── Casts ────────────────────────────────────────────────
    // is_available   → boolean (no manual truthy checks anywhere)
    // metadata       → array  (JSON column, auto encode/decode)
    // published_at   → date   (Carbon instance, date only — no time component)
    protected $casts = [
        'is_available' => 'boolean',
        'metadata' => 'array',
        'published_at' => 'date',
    ];

    // ── Accessor (Attribute cast) ─────────────────────────────
    // Computed slug read from the title — never stored separately.
    // Alternatively store it in the DB; this shows the pattern.
    protected function slug(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::slug($this->title),
        );
    }

    // ── Relationships ─────────────────────────────────────────
    // belongsTo (inverse of the hasMany on Category)
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Many-to-many with Authors through the author_book pivot table
    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class);
    }

    // One-to-many: a book can be borrowed multiple times (by different users)
    public function borrowRecords(): HasMany
    {
        return $this->hasMany(BorrowRecord::class);
    }

    // One-to-many: a book can have many reviews
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
