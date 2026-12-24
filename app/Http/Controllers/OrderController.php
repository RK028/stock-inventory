<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Web (Blade) screens for orders. Uses the same validation and OrderService as the API.
 */
class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $orders = Order::with('customer')
            ->withCount('items')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('customer', function ($customer) use ($search) {
                    $customer->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders', 'search'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')
            ->get(['id', 'name', 'code', 'price', 'tax_percentage', 'stock_on_hand']);

        return view('orders.create', compact('products'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        // If stock runs out between validation and saving, the service throws a
        // ValidationException and Laravel sends the user back to the form with the error.
        $order = $this->orderService->createOrder($request->validated());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order #{$order->id} was created successfully.");
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'items.product', 'stockMovements.product']);

        return view('orders.show', compact('order'));
    }

    /**
     * A printable bill (invoice) for the order. The browser's print dialog can also save it as a PDF.
     */
    public function bill(Order $order): View
    {
        $order->load(['customer', 'items.product']);

        $billNumber = 'INV-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);

        // Tax summary grouped by rate, e.g. 5% on 1298.00 = 64.90, 18% on 294.00 = 52.92.
        $taxSummary = $order->items
            ->groupBy(fn ($item) => (string) (float) $item->tax_percentage)
            ->map(fn ($items, $rate) => [
                'rate' => (float) $rate,
                'taxable' => $items->sum(fn ($item) => round($item->unit_price * $item->quantity, 2)),
                'tax' => $items->sum(fn ($item) => (float) $item->tax_amount),
            ])
            ->sortKeys(SORT_NUMERIC)
            ->values();

        return view('orders.bill', compact('order', 'billNumber', 'taxSummary'));
    }
}
