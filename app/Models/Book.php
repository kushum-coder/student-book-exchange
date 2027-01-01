<?php

namespace App\Models;

use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'author', 'isbn', 'condition', 'listing_type', 'price', 'description', 'image', 'status'])]
class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    // Allowed values, used in forms and validation
    public const CONDITIONS = [
        'new' => 'New',
        'like_new' => 'Like New',
        'good' => 'Good',
        'fair' => 'Fair',
    ];

    public const LISTING_TYPES = [
        'sell' => 'For Sale',
        'exchange' => 'For Exchange',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    // A book belongs to the user who listed it
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}