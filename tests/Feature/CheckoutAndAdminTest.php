<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CheckoutAndAdminTest extends TestCase
{
    use RefreshDatabase;

    private function seedFlagship(int $stock = 11): Product
    {
        return Product::create([
            'name' => 'DEABLA Zip Hoodie - Love Bombing',
            'price' => 350000,
            'stock' => $stock,
            'category' => 'Heavyweight Hoodie',
            'image' => 'Love Bombing.webp',
        ]);
    }

    private function configureAdminCredentials(): void
    {
        config([
            'app.admin_username' => 'jekih',
            'app.admin_password_hash' => Hash::make('deabla'),
        ]);
    }

    public function test_order_validation_and_out_of_stock_are_rejected(): void
    {
        $this->seedFlagship(0);

        $this->postJson('/simpan-order', [
            'name' => '',
            'phone' => '021999',
            'product' => 'Produk Tidak Ada',
            'size' => 'S',
            'address' => '',
            'payment_method' => 'cash',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['name', 'phone', 'product', 'size', 'address', 'payment_method']);

        $this->postJson('/simpan-order', [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'product' => 'DEABLA Zip Hoodie - Love Bombing',
            'size' => 'L',
            'address' => 'Jl. Ahmad Yani No. 10, Bekasi',
            'payment_method' => 'qris',
        ])->assertStatus(422)
          ->assertJson(['success' => false, 'message' => 'Stok produk sedang habis.']);
    }

    public function test_valid_order_enforces_server_price_and_decrements_stock(): void
    {
        $product = $this->seedFlagship(5);

        $response = $this->postJson('/simpan-order', [
            'name' => 'Raka Pratama',
            'phone' => '081234567890',
            'product' => $product->name,
            'price' => 1,
            'size' => 'XL',
            'address' => 'Jl. Kemang Pratama No. 12, Bekasi',
            'payment_method' => 'qris',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'price' => 350000,
                'remaining_stock' => 4,
            ]);

        $this->assertDatabaseHas('orders', [
            'name' => 'Raka Pratama',
            'price' => 350000,
            'size' => 'XL',
            'status' => 'Pending',
        ]);

        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_admin_routes_require_authentication_and_verify_credentials(): void
    {
        $this->configureAdminCredentials();

        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->post('/admin/stock/1', ['action' => 'add'])->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'username' => 'jekih',
            'password' => 'salah',
        ])->assertSessionHas('error');

        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'username' => 'jekih',
            'password' => 'deabla',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')->assertStatus(200);
    }

    public function test_cash_flow_includes_dikirim_and_diproses_and_escapes_xss_in_search(): void
    {
        $this->configureAdminCredentials();
        $this->seedFlagship(10);

        $xssName = "'); alert('xss'); //";

        Order::create([
            'order_id' => 'DBL-261218-111111',
            'name' => $xssName,
            'phone' => '081234567890',
            'product' => 'DEABLA Zip Hoodie - Love Bombing',
            'price' => 350000,
            'size' => 'L',
            'address' => 'Bekasi',
            'payment_method' => 'qris',
            'status' => 'Dikirim',
        ]);

        Order::create([
            'order_id' => 'DBL-261218-222222',
            'name' => 'Andi',
            'phone' => '081298765432',
            'product' => 'DEABLA Zip Hoodie - Love Bombing',
            'price' => 350000,
            'size' => 'M',
            'address' => 'Jakarta',
            'payment_method' => 'bca',
            'status' => 'Diproses',
        ]);

        Order::create([
            'order_id' => 'DBL-261218-333333',
            'name' => 'Citra',
            'phone' => '081211112222',
            'product' => 'DEABLA Zip Hoodie - Love Bombing',
            'price' => 350000,
            'size' => 'XL',
            'address' => 'Bandung',
            'payment_method' => 'qris',
            'status' => 'Pending',
        ]);

        $response = $this->withSession(['admin_logged_in' => true])
            ->get('/admin/dashboard');

        $response->assertStatus(200)
            ->assertViewHas('totalPemasukan', 700000)
            ->assertViewHas('totalPending', 350000)
            ->assertDontSee("x-show=\"searchNota === '' || '");
    }

    public function test_admin_can_manage_products_stock_and_order_lifecycle(): void
    {
        $this->configureAdminCredentials();
        $product = $this->seedFlagship(5);

        $this->withSession(['admin_logged_in' => true])
            ->post('/admin/stock/'.$product->id, ['action' => 'add', 'amount' => 3])
            ->assertRedirect('/admin/dashboard');
        $this->assertSame(8, $product->fresh()->stock);

        $this->withSession(['admin_logged_in' => true])
            ->post('/admin/stock/'.$product->id, ['action' => 'reduce', 'amount' => 20])
            ->assertRedirect('/admin/dashboard');
        $this->assertSame(0, $product->fresh()->stock);

        $this->withSession(['admin_logged_in' => true])
            ->post('/admin/product/store', [
                'name' => 'DEABLA Boxy Knitwear',
                'price' => -100,
                'stock' => -5,
                'category' => 'Knitwear',
            ])->assertSessionHasErrors(['price', 'stock', 'image']);

        $file = UploadedFile::fake()->image('knitwear sample.png', 400, 400);
        $this->withSession(['admin_logged_in' => true])
            ->post('/admin/product/store', [
                'name' => 'DEABLA Boxy Knitwear',
                'price' => 280000,
                'stock' => 15,
                'category' => 'Knitwear',
                'image' => $file,
            ])->assertRedirect('/admin/dashboard');

        $created = Product::where('name', 'DEABLA Boxy Knitwear')->first();
        $this->assertNotNull($created);
        $this->assertStringNotContainsString(' ', $created->image);

        $uploadedPath = public_path('images/'.$created->image);
        if (file_exists($uploadedPath)) {
            @unlink($uploadedPath);
        }

        $order = Order::create([
            'order_id' => 'DBL-261218-444444',
            'name' => 'Dina',
            'phone' => '081345678901',
            'product' => $product->name,
            'price' => 350000,
            'size' => 'M',
            'address' => 'Bekasi',
            'payment_method' => 'qris',
            'status' => 'Pending',
        ]);

        $this->withSession(['admin_logged_in' => true])
            ->post('/admin/order/status/'.$order->order_id, ['status' => 'Dikirim'])
            ->assertRedirect();
        $this->assertSame('Dikirim', $order->fresh()->status);

        $this->withSession(['admin_logged_in' => true])
            ->delete('/admin/order/delete/'.$order->order_id)
            ->assertRedirect();
        $this->assertDatabaseMissing('orders', ['order_id' => $order->order_id]);
    }
}
