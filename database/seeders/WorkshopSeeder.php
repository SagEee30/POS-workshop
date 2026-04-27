<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class WorkshopSeeder extends Seeder
{
    public function run(): void
    {
        $stock = Category::query()->create([
            'name' => 'Stock metal',
            'sort_order' => 10,
        ]);
        $services = Category::query()->create([
            'name' => 'Workshop & services',
            'sort_order' => 20,
        ]);

        Product::query()->create([
            'category_id' => $stock->id,
            'name' => 'Mild steel sheet 2 mm',
            'sku' => 'MS-2MM',
            'unit' => 'm2',
            'unit_price' => 45.00,
            'track_stock' => true,
            'stock_qty' => 12.5,
            'is_active' => true,
        ]);
        Product::query()->create([
            'category_id' => $stock->id,
            'name' => 'Aluminium bar 20×20',
            'sku' => 'AL-20-20',
            'unit' => 'm',
            'unit_price' => 8.50,
            'track_stock' => true,
            'stock_qty' => 48.0,
            'is_active' => true,
        ]);
        Product::query()->create([
            'category_id' => $services->id,
            'name' => 'Cutting (per cut)',
            'sku' => null,
            'unit' => 'pc',
            'unit_price' => 3.00,
            'track_stock' => false,
            'stock_qty' => null,
            'is_active' => true,
        ]);
    }
}
