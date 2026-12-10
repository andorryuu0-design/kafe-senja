<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // Kategori menu
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Daftar bahan dalam resep
    public function recipeItems(): HasMany
    {
        return $this->hasMany(RecipeItem::class);
    }

    // Riwayat menu dalam pesanan
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
