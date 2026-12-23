<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::orderBy('id')->pluck('id')->values();

        if ($categoryIds->isEmpty()) {
            throw new RuntimeException(
                'Please create product categories before running ProductSeeder.'
            );
        }

        $products = [
            [
                'name' => 'HP ProBook 450 G10',
                'sku' => 'HP-PB450-G10',
                'description' => 'Business laptop with Intel Core i5 processor, 16GB RAM and 512GB SSD.',
                'price' => 125000,
                'duration' => '1 Year Warranty',
                'stock_quantity' => 12,
                'low_stock_threshold' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Dell Latitude 5440',
                'sku' => 'DELL-LAT5440',
                'description' => 'Professional laptop suitable for office and business use.',
                'price' => 138000,
                'duration' => '1 Year Warranty',
                'stock_quantity' => 8,
                'low_stock_threshold' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Lenovo ThinkPad E14',
                'sku' => 'LEN-TP-E14',
                'description' => 'Reliable business laptop with a durable design.',
                'price' => 112000,
                'duration' => '1 Year Warranty',
                'stock_quantity' => 6,
                'low_stock_threshold' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'HP LaserJet Pro Printer',
                'sku' => 'HP-LJ-PRO',
                'description' => 'Monochrome laser printer for office printing.',
                'price' => 32000,
                'duration' => '1 Year Warranty',
                'stock_quantity' => 5,
                'low_stock_threshold' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Logitech Wireless Mouse',
                'sku' => 'LOG-M185',
                'description' => 'Wireless optical mouse with USB receiver.',
                'price' => 1800,
                'duration' => '6 Months Warranty',
                'stock_quantity' => 25,
                'low_stock_threshold' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'HP USB Keyboard',
                'sku' => 'HP-USB-KB01',
                'description' => 'Full-size USB wired keyboard.',
                'price' => 1500,
                'duration' => '6 Months Warranty',
                'stock_quantity' => 18,
                'low_stock_threshold' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'TP-Link WiFi Router',
                'sku' => 'TPL-ARCHER-C6',
                'description' => 'Dual-band wireless router for home and office networks.',
                'price' => 6500,
                'duration' => '1 Year Warranty',
                'stock_quantity' => 0,
                'low_stock_threshold' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Samsung 24 Inch Monitor',
                'sku' => 'SAM-MON-24',
                'description' => '24-inch Full HD LED computer monitor.',
                'price' => 18500,
                'duration' => '1 Year Warranty',
                'stock_quantity' => 9,
                'low_stock_threshold' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'USB Flash Drive 64GB',
                'sku' => 'USB-64GB-01',
                'description' => '64GB USB storage device.',
                'price' => 1200,
                'duration' => '6 Months Warranty',
                'stock_quantity' => 40,
                'low_stock_threshold' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'VGA to HDMI Adapter',
                'sku' => 'ADP-VGA-HDMI',
                'description' => 'Display adapter for connecting compatible devices.',
                'price' => 950,
                'duration' => null,
                'stock_quantity' => 0,
                'low_stock_threshold' => 5,
                'is_active' => false,
            ],
        ];

        foreach ($products as $index => $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                array_merge($product, [
                    'category_id' => $categoryIds[$index % $categoryIds->count()],
                ])
            );
        }
    }
}
