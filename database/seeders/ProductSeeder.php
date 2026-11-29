<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Classic Blue Denim Jacket',
            'price' => '45.00',
            'image' => 'images/product-01.jpg',
        ]);

        Product::create([
            'name' => 'Lightweight Cotton T-Shirt',
            'price' => '20.00',
            'image' => 'images/product-02.jpg',
        ]);
    }
}