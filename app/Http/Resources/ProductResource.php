<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Product
 */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'price' => round((float) $this->price, 2),
            'tax_percentage' => (float) $this->tax_percentage,
            'stock_on_hand' => $this->stock_on_hand,
            'stock_status' => match (true) {
                $this->stock_on_hand <= 0 => 'out_of_stock',
                $this->stock_on_hand <= Product::lowStockThreshold() => 'low_stock',
                default => 'in_stock',
            },
        ];
    }
}
