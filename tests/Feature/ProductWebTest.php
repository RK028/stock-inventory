<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_list_shows_products_with_stock_status(): void
    {
        Product::factory()->create(['name' => 'Green Tea', 'code' => 'PRD-T1', 'stock_on_hand' => 50]);
        Product::factory()->create(['name' => 'Sugar', 'code' => 'PRD-S1', 'stock_on_hand' => 2]);
        Product::factory()->create(['name' => 'Salt', 'code' => 'PRD-S2', 'stock_on_hand' => 0]);

        $this->get('/products')
            ->assertOk()
            ->assertSeeInOrder(['Green Tea', 'In stock', 'Salt', 'Out of stock', 'Sugar', 'Low stock']);
    }

    public function test_product_list_can_be_searched_and_filtered(): void
    {
        Product::factory()->create(['name' => 'Green Tea', 'code' => 'PRD-T1', 'stock_on_hand' => 50]);
        Product::factory()->create(['name' => 'Coffee', 'code' => 'PRD-C1', 'stock_on_hand' => 30]);
        Product::factory()->create(['name' => 'Sugar', 'code' => 'PRD-S1', 'stock_on_hand' => 2]);

        // (Sugar is low on stock, so it always appears in the low-stock alert banner.)
        $this->get('/products?search=t1')->assertSee('Green Tea')->assertDontSee('Coffee');
        $this->get('/products?stock=low')->assertSee('Sugar')->assertDontSee('Green Tea');
    }

    public function test_add_product_form_is_shown(): void
    {
        $this->get('/products/create')
            ->assertOk()
            ->assertSee('Add Product')
            ->assertSee('name="code"', false);
    }

    public function test_a_product_can_be_added_with_opening_stock(): void
    {
        $this->post('/products', [
            'name' => '  Coconut Oil 1L ',
            'code' => ' prd-00013 ',
            'price' => '245.50',
            'tax_percentage' => '5',
            'stock_on_hand' => '40',
        ])->assertRedirect('/products')->assertSessionHas('success');

        $product = Product::where('code', 'PRD-00013')->firstOrFail();
        $this->assertSame('Coconut Oil 1L', $product->name);
        $this->assertSame(245.5, $product->price);
        $this->assertSame(40, $product->stock_on_hand);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'order_id' => null,
            'movement_type' => StockMovement::TYPE_IN,
            'quantity' => 40,
            'stock_before' => 0,
            'stock_after' => 40,
        ]);
    }

    public function test_no_stock_movement_is_recorded_for_zero_opening_stock(): void
    {
        $this->post('/products', [
            'name' => 'Pepper', 'code' => 'PRD-P1', 'price' => 80, 'tax_percentage' => 0, 'stock_on_hand' => 0,
        ])->assertRedirect('/products');

        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_invalid_product_is_rejected(): void
    {
        Product::factory()->create(['code' => 'PRD-DUP']);

        $this->from('/products/create')->post('/products', [
            'name' => '',
            'code' => 'prd-dup',
            'price' => -1,
            'tax_percentage' => 150,
            'stock_on_hand' => 2.5,
        ])
            ->assertRedirect('/products/create')
            ->assertSessionHasErrors(['name', 'code', 'price', 'tax_percentage', 'stock_on_hand']);

        $this->assertDatabaseCount('products', 1);
    }
}
