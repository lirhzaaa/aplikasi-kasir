<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Buku Tulis',
                'price' => 5000,
                'stock' => 100,
            ],
            [
                'name' => 'Pensil 2B',
                'price' => 2500,
                'stock' => 200,
            ],
            [
                'name' => 'Penghapus',
                'price' => 1000,
                'stock' => 150,
            ],
            [
                'name' => 'Penggaris 30cm',
                'price' => 4000,
                'stock' => 75,
            ],
            [
                'name' => 'Bolpoin Hitam',
                'price' => 3500,
                'stock' => 120,
            ],
            [
                'name' => 'Tipe-X',
                'price' => 7500,
                'stock' => 50,
            ],
            [
                'name' => 'Kertas HVS A4',
                'price' => 45000,
                'stock' => 30,
            ],
            [
                'name' => 'Stapler',
                'price' => 15000,
                'stock' => 25,
            ],
            [
                'name' => 'Isi Stapler',
                'price' => 3000,
                'stock' => 80,
            ],
            [
                'name' => 'Spidol Hitam',
                'price' => 8500,
                'stock' => 60,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
