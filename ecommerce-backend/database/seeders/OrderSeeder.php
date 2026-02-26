<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Sample Order 1
        $order1 = Order::create([
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'total_price' => 0
        ]);

        $items1 = [
            ['product_id' => 1, 'quantity' => 2], // iPhone 14
            ['product_id' => 2, 'quantity' => 1], // Samsung Galaxy S23
        ];

        $total1 = 0;
        foreach ($items1 as $item) {
            $price = \App\Models\Product::find($item['product_id'])->price * $item['quantity'];
            $total1 += $price;

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $price,
            ]);
        }

        $order1->update(['total_price' => $total1]);

        // Sample Order 2
        $order2 = Order::create([
            'customer_name' => 'Jane Smith',
            'customer_email' => 'jane@example.com',
            'total_price' => 0
        ]);

        $items2 = [
            ['product_id' => 3, 'quantity' => 1], // MacBook Air
            ['product_id' => 5, 'quantity' => 3], // Sony WH-1000XM5
        ];

        $total2 = 0;
        foreach ($items2 as $item) {
            $price = \App\Models\Product::find($item['product_id'])->price * $item['quantity'];
            $total2 += $price;

            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $price,
            ]);
        }

        $order2->update(['total_price' => $total2]);
    }
}