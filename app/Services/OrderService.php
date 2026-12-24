<?php

namespace App\Services;

use App\Jobs\SendOrderConfirmation;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Create an order, deduct stock and log stock movements in a single transaction.
     *
     * Expects already-validated data (see StoreOrderRequest):
     *   [
     *     'customer_name'  => 'Ravi Kumar',
     *     'customer_email' => 'ravi@example.com',
     *     'items' => [ ['product_id' => 1, 'quantity' => 2], ... ],
     *   ]
     *
     * If anything fails (e.g. stock ran out since validation), every change is rolled back.
     * On success, a SendOrderConfirmation job is queued to email the customer.
     *
     * @throws ValidationException when a product does not have enough stock.
     */
    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $customer = $this->findOrCreateCustomer($data['customer_name'], $data['customer_email']);

            $items = collect($data['items']);

            // Lock the product rows until the transaction ends, so two orders placed at the same
            // moment cannot both sell the same stock. Locking in id order avoids deadlocks.
            $products = Product::whereIn('id', $items->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $this->ensureStockIsAvailable($items->all(), $products);

            $order = Order::create([
                'customer_id' => $customer->id,
                'status' => Order::STATUS_PENDING,
            ]);

            $subtotal = 0.0;
            $taxAmount = 0.0;

            foreach ($items as $item) {
                /** @var Product $product */
                $product = $products[$item['product_id']];
                $quantity = (int) $item['quantity'];

                // Prices and tax always come from the database, never from the client.
                $unitPrice = round((float) $product->price, 2);
                $taxPercentage = (float) $product->tax_percentage;
                $lineSubtotal = round($unitPrice * $quantity, 2);
                $lineTax = round($lineSubtotal * $taxPercentage / 100, 2);
                $lineTotal = round($lineSubtotal + $lineTax, 2);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'tax_percentage' => $taxPercentage,
                    'tax_amount' => $lineTax,
                    'line_total' => $lineTotal,
                ]);

                $this->deductStock($product, $quantity, $order);

                $subtotal += $lineSubtotal;
                $taxAmount += $lineTax;
            }

            $order->update([
                'subtotal' => round($subtotal, 2),
                'tax_amount' => round($taxAmount, 2),
                'grand_total' => round($subtotal + $taxAmount, 2),
            ]);

            // Queued only once the transaction commits, so a rolled-back order never sends an email.
            SendOrderConfirmation::dispatch($order)->afterCommit();

            return $order->load(['customer', 'items.product']);
        });
    }

    /**
     * Reuse the customer with this email, or create a new one.
     * An existing customer's stored name is kept as is.
     */
    private function findOrCreateCustomer(string $name, string $email): Customer
    {
        return Customer::firstOrCreate(
            ['email' => strtolower(trim($email))],
            ['name' => trim($name)],
        );
    }

    /**
     * Re-check stock against the locked rows. The form request checks this too, but stock
     * may have changed between validation and now, so this check is the one that counts.
     *
     * @throws ValidationException
     */
    private function ensureStockIsAvailable(array $items, $products): void
    {
        $errors = [];

        foreach ($items as $index => $item) {
            $product = $products->get($item['product_id']);

            if (! $product) {
                $errors["items.$index.product_id"] = 'The selected product does not exist.';
            } elseif ($item['quantity'] > $product->stock_on_hand) {
                $errors["items.$index.quantity"] =
                    "Only {$product->stock_on_hand} unit(s) of {$product->name} ({$product->code}) are in stock.";
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * Reduce the product's stock and record the movement against the order.
     */
    private function deductStock(Product $product, int $quantity, Order $order): void
    {
        $stockBefore = $product->stock_on_hand;
        $stockAfter = $stockBefore - $quantity;

        $product->update(['stock_on_hand' => $stockAfter]);

        StockMovement::create([
            'product_id' => $product->id,
            'order_id' => $order->id,
            'movement_type' => StockMovement::TYPE_OUT,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
        ]);
    }
}
