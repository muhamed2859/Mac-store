<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_submission_creates_an_order_and_lists_it_on_the_dashboard(): void
    {
        $product = $this->createProduct();
        $this->withSession(['cart' => [$product->id => 2]])
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Delivery details')
            ->assertSee(route('orders.store'), false);

        $response = $this->post(route('orders.store'), [
            'customer_name' => 'Mona Hassan',
            'phone' => '01012345678',
            'address' => '12 Nile Street, Cairo',
        ]);

        $response->assertRedirect(route('cart.index'))
            ->assertSessionHas('success')
            ->assertSessionMissing('cart');
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Mona Hassan',
            'phone' => '01012345678',
            'address' => '12 Nile Street, Cairo',
            'payment_method' => 'cash_on_delivery',
            'status' => 'pending',
            'total' => 50,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 25,
            'quantity' => 2,
            'subtotal' => 50,
        ]);
        $this->assertSame(1, $product->fresh()->count);

        $admin = Admin::create([
            'name' => 'Dashboard Admin',
            'email' => 'orders-dashboard@example.com',
            'phone' => '01000000000',
            'password' => 'password',
            'role' => 'Admin',
            'img' => 'admins/dashboard-admin.jpg',
        ]);

        $this->actingAs($admin, 'plain')
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee(route('order.index'), false)
            ->assertDontSee('Mona Hassan');

        $this->get(route('order.index'))
            ->assertOk()
            ->assertSee('Customer Orders')
            ->assertSee('Mona Hassan')
            ->assertSee('12 Nile Street, Cairo')
            ->assertSee('Test Product × 2')
            ->assertSee('Pending');
    }

    public function test_order_is_rejected_when_cart_quantity_exceeds_current_stock(): void
    {
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 4]])
            ->post(route('orders.store'), [
                'customer_name' => 'Mona Hassan',
                'phone' => '01012345678',
                'address' => '12 Nile Street, Cairo',
            ])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(3, $product->fresh()->count);
    }

    private function createProduct(): Product
    {
        $categoryId = DB::table('categories')->insertGetId([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'price' => 25,
            'sale' => 0,
            'count' => 3,
            'category_id' => $categoryId,
        ]);
    }
}
