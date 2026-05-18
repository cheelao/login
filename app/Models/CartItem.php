<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'category_id', 'name', 'date', 'time', 'type', 'label', 'is_favorite', 'due_date', 'priority', 'notes', 'archived_at'])]
class CartItem extends Model
{
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'due_date' => 'datetime',
        'archived_at' => 'datetime',
        'is_favorite' => 'boolean',
    ];

    /**
     * Get the user that owns the cart item.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category that owns the cart item.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
