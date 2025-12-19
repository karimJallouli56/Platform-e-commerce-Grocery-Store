<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductAttribute;
use Illuminate\Database\Seeder;

class ProductAttributesSeeder extends Seeder
{
    public function run(): void
    {
        // Example: get existing products
        $products = Product::take(5)->get(); // limit for testing

        foreach ($products as $product) {
            ProductAttribute::create([
                'product_id' => $product->id,
                'attribute' => 'Color',
                'value' => 'Red'
            ]);

            ProductAttribute::create([
                'product_id' => $product->id,
                'attribute' => 'Size',
                'value' => 'Large'
            ]);
        }
    }
}
