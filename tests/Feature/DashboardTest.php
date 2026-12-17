<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_current_catalog_inventory_and_uploaded_photos(): void
    {
        $admin = Admin::create([
            'name' => 'Dashboard Admin',
            'email' => 'dashboard@example.com',
            'phone' => '1234567890',
            'password' => 'password',
            'role' => 'Admin',
            'img' => 'admins/dashboard-admin.jpg',
        ]);
        $categoryId = DB::table('categories')->insertGetId([
            'name' => 'Living Room',
            'slug' => 'living-room',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $healthyProduct = $this->createProduct($categoryId, 'Sofa', 9);
        $this->createProduct($categoryId, 'Chair', 4);
        $this->createProduct($categoryId, 'Table', 0);
        DB::table('imgs')->insert([
            'imgName' => 'images/products/uploaded-sofa.jpg',
            'product_id' => $healthyProduct->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin, 'plain')
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee(now()->format('F j, Y'))
            ->assertSee('Sofa')
            ->assertSee(asset('storage/images/products/uploaded-sofa.jpg'), false)
            ->assertSee('"monthlyProductAdditions":[0,0,0,0,0,0,0,0,0,0,0,3]', false)
            ->assertSee('"stockCounts":[1,1,1]', false)
            ->assertDontSee('product-mini-1.jpg');
    }

    private function createProduct(int $categoryId, string $name, int $stock): Product
    {
        return Product::create([
            'name' => $name,
            'slug' => str($name)->slug(),
            'price' => 100,
            'sale' => 0,
            'count' => $stock,
            'category_id' => $categoryId,
        ]);
    }
}
