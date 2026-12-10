<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'ingredient_id',
        'order_id',
        'created_by',
        'type',
        'quantity',
        'occurred_at',
        'note',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'occurred_at' => 'date',
    ];

    // Relasi ke bahan baku
    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    // Relasi ke pesanan
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke pengguna yang mencatat
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
