<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $expectedUser = (string) config('app.admin_username');
        $expectedHash = (string) config('app.admin_password_hash');

        if (
            $expectedHash !== ''
            && hash_equals($expectedUser, $validated['username'])
            && Hash::check($validated['password'], $expectedHash)
        ) {
            $request->session()->regenerate();
            $request->session()->put('admin_logged_in', true);

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password tidak sesuai.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_logged_in');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Berhasil keluar dari panel admin.');
    }

    public function index(): View
    {
        $products = Product::orderBy('id')->get();
        $orders = Order::latest('id')->get();

        $totalPemasukan = 0;
        $totalPending = 0;
        $paidStatuses = ['diproses', 'dikirim', 'selesai', 'success', 'completed', 'kirim'];

        foreach ($orders as $order) {
            $status = strtolower((string) $order->status);
            $price = (int) $order->price;

            if (in_array($status, $paidStatuses, true)) {
                $totalPemasukan += $price;
            } elseif ($status === 'pending') {
                $totalPending += $price;
            }
        }

        $chartData = [
            'labels' => ['Pemasukan', 'Pending'],
            'data' => [$totalPemasukan, $totalPending],
        ];

        return view('admin.index', compact('products', 'orders', 'totalPemasukan', 'totalPending', 'chartData'));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products,name'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['required', 'string', 'max:120'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $extension = $request->file('image')->extension() ?: 'png';
        $imageName = Str::uuid().'.'.$extension;
        $request->file('image')->move(public_path('images'), $imageName);

        Product::create([
            'name' => trim($validated['name']),
            'price' => (int) $validated['price'],
            'stock' => (int) $validated['stock'],
            'category' => trim($validated['category']),
            'image' => $imageName,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function deleteProduct(int $id): RedirectResponse
    {
        Product::whereKey($id)->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus.');
    }

    public function updateStock(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:add,reduce'],
            'amount' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $amount = (int) ($validated['amount'] ?? 1);

        DB::transaction(function () use ($id, $validated, $amount): void {
            $product = Product::whereKey($id)->lockForUpdate()->first();
            if (! $product) {
                return;
            }

            if ($validated['action'] === 'add') {
                $product->stock += $amount;
            } else {
                $product->stock = max(0, $product->stock - $amount);
            }

            $product->save();
        });

        return redirect()->route('admin.dashboard')->with('success', 'Stok produk berhasil diperbarui.');
    }

    public function updateOrderStatus(Request $request, string $orderId): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Pending,Diproses,Dikirim,Selesai'],
        ]);

        Order::where('order_id', trim($orderId))->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status pesanan '.trim($orderId).' berhasil diperbarui.');
    }

    public function deleteOrder(string $orderId): RedirectResponse
    {
        Order::where('order_id', trim($orderId))->delete();

        return back()->with('success', 'Riwayat pesanan '.trim($orderId).' berhasil dihapus.');
    }
}
