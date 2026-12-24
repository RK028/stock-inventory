<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'price',
        'tax_percentage',
        'stock_on_hand',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'tax_percentage' => 'decimal:2',
            'stock_on_hand' => 'integer',
        ];
    }

    /**
     * Stock level at or below which a product counts as "low stock".
     * Set with LOW_STOCK_THRESHOLD in .env (see config/inventory.php); defaults to 5.
     */
    public static function lowStockThreshold(): int
    {
        return (int) config('inventory.low_stock_threshold', 5);
    }

    /**
     * Products with stock at or below the threshold (out-of-stock products included).
     * Uses the configured threshold unless one is passed in.
     */
    public function scopeLowStock(Builder $query, ?int $threshold = null): Builder
    {
        return $query->where('stock_on_hand', '<=', $threshold ?? self::lowStockThreshold());
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot(['quantity', 'unit_price', 'tax_percentage', 'tax_amount', 'line_total'])
            ->withTimestamps();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
