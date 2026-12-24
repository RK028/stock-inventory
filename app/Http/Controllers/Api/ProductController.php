<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * GET /api/products?search=rice&per_page=15&page=1
     *
     * All products, sorted by name and paginated.
     * "search" matches the product name or code.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $search = trim($validated['search'] ?? '');

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate($validated['per_page'] ?? 15)
            ->withQueryString();

        return ProductResource::collection($products)->response();
    }

    /**
     * GET /api/products/low-stock?threshold=5
     *
     * Products whose stock is at or below the threshold (default: LOW_STOCK_THRESHOLD in .env), out-of-stock ones included,
     * with the lowest stock first. Not paginated: it is a short re-order list.
     */
    public function lowStock(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        $threshold = (int) ($validated['threshold'] ?? Product::lowStockThreshold());

        $products = Product::lowStock($threshold)
            ->orderBy('stock_on_hand')
            ->orderBy('name')
            ->get();

        return ProductResource::collection($products)
            ->additional([
                'threshold' => $threshold,
                'count' => $products->count(),
                'out_of_stock_count' => $products->where('stock_on_hand', '<=', 0)->count(),
            ])
            ->response();
    }
}
