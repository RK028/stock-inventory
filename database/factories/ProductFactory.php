<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => ucwords(fake()->words(fake()->numberBetween(2, 3), true)),
            'code' => fake()->unique()->bothify('PRD-??###'),
            'price' => fake()->randomFloat(2, 10, 5000),
            'tax_percentage' => fake()->randomElement([0, 5, 12, 18, 28]),
            'stock_on_hand' => fake()->numberBetween(10, 200),
        ];
    }

    /**
     * A product with no stock, useful for testing that orders are refused.
     */
    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock_on_hand' => 0]);
    }

    /**
     * A product with only a few units left.
     */
    public function lowStock(): static
    {
        return $this->state(fn () => ['stock_on_hand' => fake()->numberBetween(1, 5)]);
    }
}
