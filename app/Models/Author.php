<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['name', 'bio'];

    // Inverse of Book::authors()
    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class);
    }
}
