<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Product::insert([
            ['name' => 'iPhone 14', 'description' => 'Latest Apple smartphone', 'price' => 4200.00, 'stock' => 10],
            ['name' => 'Samsung Galaxy S23', 'description' => 'High-end Android phone', 'price' => 3800.00, 'stock' => 15],
            ['name' => 'MacBook Air', 'description' => 'Lightweight Apple laptop', 'price' => 5500.00, 'stock' => 5],
            ['name' => 'Dell XPS 13', 'description' => 'Premium Windows laptop', 'price' => 4500.00, 'stock' => 7],
        ]);
    }
}
