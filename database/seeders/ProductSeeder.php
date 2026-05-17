<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop Gamer',
            'description' => 'Laptop videojuegos',
            'price' => 25000,
            'stock' => 5,
        ]);

        Product::create([
            'name' => 'Mouse',
            'description' => 'Mouse con leds',
            'price' => 800,
            'stock' => 15,
        ]);

        Product::create([
            'name' => 'Playera Negra',
            'description' => 'Playera de algodón suave',
            'price' => 250,
            'stock' => 20,
        ]);

        Product::create([
            'name' => 'Sudadera',
            'description' => 'Sudadera gris',
            'price' => 600,
            'stock' => 10,
        ]);

        Product::create([
            'name' => 'Sofá',
            'description' => 'Sofá para sala',
            'price' => 7000,
            'stock' => 3,
        ]);

        Product::create([
            'name' => 'Mesa',
            'description' => 'Mesa de cristal',
            'price' => 3200,
            'stock' => 7,
        ]);

        Product::create([
            'name' => 'Audífonos',
            'description' => 'Audífonos inalámbricos',
            'price' => 1200,
            'stock' => 12,
        ]);

        Product::create([
            'name' => 'Lámpara LED',
            'description' => 'Lámpara moderna',
            'price' => 450,
            'stock' => 9,
        ]);
    }
}