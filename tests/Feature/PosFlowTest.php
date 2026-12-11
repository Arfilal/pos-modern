<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReturn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create(['name' => 'Makanan', 'slug' => 'makanan']);
        $this->product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'PRD-TEST-1',
            'name' => 'Produk Uji',
            'buy_price' => 10000,
            'sell_price' => 15000,
            'stock' => 10,
            'min_stock_alert' => 2,
        ]);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->kasir = User::factory()->create(['role' => 'kasir']);
        $this->pembeli = User::factory()->create(['role' => 'pembeli']);
    }

    public function test_role_middleware_blocks_pembeli_from_pos(): void
    {
        $this->actingAs($this->pembeli)->get('/pos')->assertForbidden();
        $this->actingAs($this->kasir)->get('/pos')->assertOk();
        $this->actingAs($this->kasir)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_cash_pos_transaction_deducts_stock_and_logs_movement(): void
    {
        $this->actingAs($this->kasir)
            ->post('/pos', [
                'items' => [['product_id' => $this->product->id, 'quantity' => 2]],
                'payment_method' => 'cash',
                'paid_amount' => 50000,
            ])
            ->assertRedirect();

        $this->assertSame(8, $this->product->fresh()->stock);
        $this->assertDatabaseHas('orders', ['payment_method' => 'cash', 'payment_status' => 'paid', 'total_amount' => 30000]);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $this->product->id, 'type' => 'out', 'quantity' => -2]);
    }

    public function test_xendit_webhook_marks_paid_idempotently_and_deducts_stock_once(): void
    {
        $this->actingAs($this->pembeli)
            ->post('/catalog/checkout', [
                'items' => [['product_id' => $this->product->id, 'quantity' => 3]],
                'payment_method' => 'xendit',
            ])
            ->assertRedirect();

        $order = Order::first();
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame(10, $this->product->fresh()->stock);

        $payload = ['external_id' => $order->invoice_number, 'status' => 'PAID', 'id' => $order->xendit_invoice_id];
        $this->postJson('/api/webhooks/xendit', $payload)->assertOk();
        $this->postJson('/api/webhooks/xendit', $payload)->assertOk();

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame(7, $this->product->fresh()->stock);
    }

    public function test_restock_and_opname_adjust_stock_with_movements(): void
    {
        $this->actingAs($this->kasir)
            ->post('/warehouse/restock', ['product_id' => $this->product->id, 'quantity' => 5, 'note' => 'uji'])
            ->assertRedirect();
        $this->assertSame(15, $this->product->fresh()->stock);

        $this->actingAs($this->kasir)
            ->post('/warehouse/opname', ['items' => [$this->product->id => ['physical_stock' => 12]], 'note' => 'uji opname'])
            ->assertRedirect();
        $this->assertSame(12, $this->product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $this->product->id, 'type' => 'opname', 'quantity' => -3]);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $this->product->id, 'type' => 'in', 'quantity' => 5]);
    }

    public function test_return_approve_restocks_layak_jual_items(): void
    {
        $this->actingAs($this->kasir)
            ->post('/pos', [
                'items' => [['product_id' => $this->product->id, 'quantity' => 2]],
                'payment_method' => 'cash',
                'paid_amount' => 30000,
            ])
            ->assertRedirect();
        $order = Order::first();
        $this->assertSame(8, $this->product->fresh()->stock);

        $this->actingAs($this->kasir)
            ->post('/returns', [
                'invoice_number' => $order->invoice_number,
                'reason' => 'Cacat',
                'condition' => 'layak_jual',
                'items' => [['product_id' => $this->product->id, 'quantity' => 1]],
            ])
            ->assertRedirect();

        $return = ProductReturn::first();
        $this->actingAs($this->admin)
            ->patch("/returns/{$return->id}/approve")
            ->assertRedirect();

        $this->assertSame('approved', $return->fresh()->status);
        $this->assertSame(9, $this->product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $this->product->id, 'type' => 'return', 'quantity' => 1]);
    }
}
