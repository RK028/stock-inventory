<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Web (Blade) screens for products: list and add.
 */
class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $stock = (string) $request->query('stock', '');
        $threshold = Product::lowStockThreshold();

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($stock === 'low', fn ($query) => $query->lowStock())
            ->when($stock === 'out', fn ($query) => $query->where('stock_on_hand', '<=', 0))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('products.index', compact('products', 'search', 'stock', 'threshold'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = DB::transaction(function () use ($request) {
            $product = Product::create($request->validated());

            // Record the opening stock so the stock history starts from 0.
            if ($product->stock_on_hand > 0) {
                $product->stockMovements()->create([
                    'movement_type' => StockMovement::TYPE_IN,
                    'quantity' => $product->stock_on_hand,
                    'stock_before' => 0,
                    'stock_after' => $product->stock_on_hand,
                ]);
            }

            return $product;
        });

        return redirect()
            ->route('products.index')
            ->with('success', "Product {$product->name} ({$product->code}) was added.");
    }
}
