<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // A fixed set of recognisable store products, so the demo data reads naturally.
        $products = [
            ['name' => 'Basmati Rice 5kg',        'code' => 'PRD-00001', 'price' => 649.00, 'tax_percentage' => 5,  'stock_on_hand' => 120],
            ['name' => 'Sunflower Oil 1L',        'code' => 'PRD-00002', 'price' => 165.50, 'tax_percentage' => 5,  'stock_on_hand' => 80],
            ['name' => 'Toor Dal 1kg',            'code' => 'PRD-00003', 'price' => 172.00, 'tax_percentage' => 0,  'stock_on_hand' => 60],
            ['name' => 'Sugar 1kg',               'code' => 'PRD-00004', 'price' => 48.00,  'tax_percentage' => 5,  'stock_on_hand' => 150],
            ['name' => 'Tea Powder 500g',         'code' => 'PRD-00005', 'price' => 285.00, 'tax_percentage' => 5,  'stock_on_hand' => 45],
            ['name' => 'Instant Coffee 200g',     'code' => 'PRD-00006', 'price' => 540.00, 'tax_percentage' => 18, 'stock_on_hand' => 30],
            ['name' => 'Bath Soap (Pack of 4)',   'code' => 'PRD-00007', 'price' => 199.00, 'tax_percentage' => 18, 'stock_on_hand' => 70],
            ['name' => 'Toothpaste 150g',         'code' => 'PRD-00008', 'price' => 98.00,  'tax_percentage' => 18, 'stock_on_hand' => 90],
            ['name' => 'Detergent Powder 1kg',    'code' => 'PRD-00009', 'price' => 135.00, 'tax_percentage' => 18, 'stock_on_hand' => 4],
            ['name' => 'Biscuits Family Pack',    'code' => 'PRD-00010', 'price' => 60.00,  'tax_percentage' => 18, 'stock_on_hand' => 3],
            ['name' => 'Soft Drink 2L',           'code' => 'PRD-00011', 'price' => 95.00,  'tax_percentage' => 28, 'stock_on_hand' => 0],
            ['name' => 'Notebook (Pack of 6)',    'code' => 'PRD-00012', 'price' => 240.00, 'tax_percentage' => 12, 'stock_on_hand' => 25],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['code' => $product['code']], $product);
        }

        // Extra random products; their codes start at PRD-1xxxx so they never clash with the fixed list.
        Product::factory()
            ->count(18)
            ->sequence(fn ($sequence) => ['code' => sprintf('PRD-1%04d', $sequence->index + 1)])
            ->create();
    }
}
