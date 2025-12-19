<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $order = Order::create([
            'user_id' => 1,
            'status' => 'completed',
            'total' => 125.00
        ]);

        $order->items()->createMany([
            [
                'product_id' => 1,
                'quantity' => 2,
                'price' => 30.00
            ],
            [
                'product_id' => 2,
                'quantity' => 1,
                'price' => 65.00
            ]
        ]);
    }
}