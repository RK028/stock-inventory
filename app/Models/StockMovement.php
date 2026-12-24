<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    /** Stock added (e.g. a restock). */
    public const TYPE_IN = 'in';

    /** Stock removed (e.g. sold on an order). */
    public const TYPE_OUT = 'out';

    protected $fillable = [
        'product_id',
        'order_id',
        'movement_type',
        'quantity',
        'stock_before',
        'stock_after',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'stock_before' => 'integer',
            'stock_after' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
