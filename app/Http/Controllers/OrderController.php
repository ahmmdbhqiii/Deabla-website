<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^08[0-9]{8,12}$/'],
            'product' => ['required', 'string', 'exists:products,name'],
            'size' => ['required', 'in:M,L,XL,XXL'],
            'address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'in:qris,bca'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Nomor WhatsApp harus berupa angka, berawalan 08, dan 10 hingga 14 digit.',
            'product.required' => 'Silakan pilih produk terlebih dahulu.',
            'product.exists' => 'Produk yang dipilih tidak tersedia.',
            'size.in' => 'Ukuran harus M, L, XL, atau XXL.',
            'address.required' => 'Alamat pengiriman lengkap wajib diisi.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $result = DB::transaction(function () use ($validated) {
            $product = Product::where('name', $validated['product'])
                ->lockForUpdate()
                ->first();

            if (! $product || $product->stock <= 0) {
                return null;
            }

            $product->decrement('stock');
            $remainingStock = $product->stock;

            $orderId = 'DBL-'.now()->format('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));

            $order = Order::create([
                'order_id' => $orderId,
                'name' => trim($validated['name']),
                'phone' => trim($validated['phone']),
                'product' => $product->name,
                'price' => $product->price,
                'size' => $validated['size'],
                'address' => trim($validated['address']),
                'payment_method' => $validated['payment_method'],
                'status' => 'Pending',
            ]);

            return [
                'order' => $order,
                'remaining_stock' => $remainingStock,
            ];
        });

        if ($result === null) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk sedang habis.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'order_id' => $result['order']->order_id,
            'price' => $result['order']->price,
            'remaining_stock' => $result['remaining_stock'],
            'message' => 'Order berhasil disimpan.',
        ], 201);
    }
}
