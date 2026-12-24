<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Customer;
use App\Models\OrderItem;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    /**
     * POST /api/orders
     *
     * Validation (including the stock check) happens in StoreOrderRequest before this runs.
     * The service then saves everything in one transaction; if stock ran out in the meantime
     * it throws a ValidationException, which Laravel turns into a 422 response.
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->createOrder($request->validated());

        return (new OrderResource($order))
            ->additional(['message' => 'Order created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/customers/{email}/history?per_page=10&page=1
     *
     * A customer's order history: their details, a summary across all their orders,
     * and the orders themselves (newest first, with items), paginated.
     * The customer is found by email (case-insensitive); an unknown email returns 404.
     */
    public function customerHistory(Request $request, Customer $customer): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $orders = $customer->orders()
            ->with('items.product')
            ->latest()
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        // Every order on this page belongs to the same customer; set it once instead of querying per order.
        $orders->getCollection()->each->setRelation('customer', $customer);

        $totals = $customer->orders()
            ->selectRaw('COUNT(*) AS total_orders')
            ->selectRaw('COALESCE(SUM(subtotal), 0) AS total_subtotal')
            ->selectRaw('COALESCE(SUM(tax_amount), 0) AS total_tax')
            ->selectRaw('COALESCE(SUM(grand_total), 0) AS total_spent')
            ->selectRaw('MIN(created_at) AS first_order_at')
            ->selectRaw('MAX(created_at) AS last_order_at')
            ->toBase()
            ->first();

        $totalUnits = OrderItem::whereHas('order', fn ($query) => $query->whereBelongsTo($customer))
            ->sum('quantity');

        return OrderResource::collection($orders)
            ->additional([
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'customer_since' => $customer->created_at?->toIso8601String(),
                ],
                'summary' => [
                    'total_orders' => (int) $totals->total_orders,
                    'total_units' => (int) $totalUnits,
                    'total_subtotal' => round((float) $totals->total_subtotal, 2),
                    'total_tax' => round((float) $totals->total_tax, 2),
                    'total_spent' => round((float) $totals->total_spent, 2),
                    'first_order_at' => $totals->first_order_at ? Carbon::parse($totals->first_order_at)->toIso8601String() : null,
                    'last_order_at' => $totals->last_order_at ? Carbon::parse($totals->last_order_at)->toIso8601String() : null,
                ],
            ])
            ->response();
    }
}
