<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LowStockAlertAndBillTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        config(['inventory.low_stock_threshold' => 5]);
    }

    #[Test]
    public function the_orders_pages_show_a_low_stock_alert_listing_low_and_out_of_stock_products(): void
    {
        Product::factory()->create(['name' => 'Plenty Rice', 'code' => 'P-OK', 'stock_on_hand' => 50]);
        Product::factory()->create(['name' => 'Few Biscuits', 'code' => 'P-LOW', 'stock_on_hand' => 3]);
        Product::factory()->create(['name' => 'No Soda', 'code' => 'P-OUT', 'stock_on_hand' => 0]);

        foreach (['/orders', '/orders/create'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Low stock alert:')
                ->assertSee('2 products')
                ->assertSee('at or below 5 units')
                ->assertSee('(1 out of stock)')
                ->assertSee('Few Biscuits')
                ->assertSee('No Soda')
                ->assertDontSee('Plenty Rice (P-OK)</span> ·', false);
        }
    }

    #[Test]
    public function the_new_order_form_marks_low_stock_products_in_the_dropdown(): void
    {
        Product::factory()->create(['name' => 'Few Biscuits', 'code' => 'P-LOW', 'stock_on_hand' => 3]);

        $this->get('/orders/create')
            ->assertOk()
            ->assertSee('low stock, only 3 left')
            ->assertSee('data-low-stock="1"', false);
    }

    #[Test]
    public function no_alert_is_shown_when_every_product_has_enough_stock(): void
    {
        Product::factory()->create(['stock_on_hand' => 50]);

        $this->get('/orders')->assertOk()->assertDontSee('Low stock alert:');
    }

    #[Test]
    public function a_bill_can_be_generated_for_an_order(): void
    {
        $rice = Product::factory()->create(['name' => 'Basmati Rice 5kg', 'code' => 'PRD-00001', 'price' => 649, 'tax_percentage' => 5, 'stock_on_hand' => 120]);
        $paste = Product::factory()->create(['name' => 'Toothpaste 150g', 'code' => 'PRD-00008', 'price' => 98, 'tax_percentage' => 18, 'stock_on_hand' => 90]);

        $order = app(OrderService::class)->createOrder([
            'customer_name' => 'Ravi Kumar',
            'customer_email' => 'ravi@example.com',
            'items' => [
                ['product_id' => $rice->id, 'quantity' => 2],
                ['product_id' => $paste->id, 'quantity' => 3],
            ],
        ]);

        $billNumber = 'INV-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);

        $this->get(route('orders.bill', $order))
            ->assertOk()
            ->assertSee($billNumber)
            ->assertSee('Ravi Kumar')
            ->assertSee('ravi@example.com')
            ->assertSeeInOrder(['Basmati Rice 5kg', '649.00', '1,298.00', '64.90', '1,362.90'])
            ->assertSeeInOrder(['Toothpaste 150g', '98.00', '294.00', '52.92', '346.92'])
            // Tax summary by rate
            ->assertSeeInOrder(['Tax summary', '5%', '1,298.00', '64.90', '18%', '294.00', '52.92'])
            // Totals
            ->assertSeeInOrder(['Subtotal', '1,592.00', 'Tax', '117.82', 'Grand Total', '1,709.82'])
            ->assertSee('Print / Save as PDF');

        // The order page links to the bill.
        $this->get(route('orders.show', $order))->assertSee(route('orders.bill', $order));
    }

    #[Test]
    public function a_bill_for_an_unknown_order_returns_404(): void
    {
        $this->get('/orders/999/bill')->assertNotFound();
    }
}
