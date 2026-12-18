<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class LegacyJsonImportSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'DEABLA Zip Hoodie - Love Bombing',
                'price' => 350000,
                'stock' => 11,
                'category' => 'Heavyweight Hoodie',
                'image' => 'Love Bombing.webp',
            ],
        ];

        if (Storage::exists('admin_stock.json')) {
            $decoded = json_decode(Storage::get('admin_stock.json'), true);
            if (is_array($decoded) && count($decoded) > 0) {
                $products = $decoded;
            }
        }

        foreach ($products as $item) {
            if (empty($item['name'])) {
                continue;
            }

            $image = $item['image'] ?? 'Love Bombing.webp';
            if ($image === 'Love Bombing.png') {
                $image = 'Love Bombing.webp';
            }

            Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'price' => max(0, (int) ($item['price'] ?? 350000)),
                    'stock' => max(0, (int) ($item['stock'] ?? 0)),
                    'category' => (string) ($item['category'] ?? 'Heavyweight Hoodie'),
                    'image' => (string) $image,
                ]
            );
        }

        if (Storage::exists('admin_orders.json')) {
            $orders = json_decode(Storage::get('admin_orders.json'), true);
            if (is_array($orders)) {
                foreach (array_reverse($orders) as $order) {
                    if (empty($order['order_id'])) {
                        continue;
                    }

                    Order::firstOrCreate(
                        ['order_id' => $order['order_id']],
                        [
                            'name' => (string) ($order['name'] ?? 'Customer'),
                            'phone' => (string) ($order['phone'] ?? ''),
                            'product' => (string) ($order['product'] ?? 'DEABLA Zip Hoodie - Love Bombing'),
                            'price' => max(0, (int) ($order['price'] ?? 350000)),
                            'size' => (string) ($order['size'] ?? 'L'),
                            'address' => (string) ($order['address'] ?? ''),
                            'payment_method' => (string) ($order['payment_method'] ?? 'qris'),
                            'status' => (string) ($order['status'] ?? 'Pending'),
                        ]
                    );
                }
            }
        }
    }
}
