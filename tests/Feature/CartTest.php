<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_a_product_updates_the_navigation_cart(): void
    {
        $product = $this->createProduct();

        $this->from(route('shop.details', $product))
            ->post(route('cart.store', $product), ['quantity' => 2])
            ->assertRedirect(route('shop.details', $product));

        $this->get(route('shop.details', $product))
            ->assertOk()
            ->assertSee('cart-label">2</span>', false)
            ->assertSee('$50.00');
    }

    public function test_adding_more_than_available_stock_is_rejected(): void
    {
        $product = $this->createProduct();

        $this->from(route('shop.details', $product))
            ->post(route('cart.store', $product), ['quantity' => 4])
            ->assertRedirect(route('shop.details', $product))
            ->assertSessionHasErrors('quantity');

        $this->assertSame([], session('cart', []));
    }

    public function test_the_selected_product_image_is_shown_in_the_navigation_cart(): void
    {
        $product = $this->createProduct();
        $this->createImage($product, 'first-image.jpg');
        $selectedImageId = $this->createImage($product, 'selected-image.jpg');

        $this->from(route('shop.details', $product))
            ->post(route('cart.store', $product), [
                'quantity' => 1,
                'image_id' => $selectedImageId,
            ])
            ->assertRedirect(route('shop.details', $product));

        $this->assertSame($selectedImageId, session("cart_images.{$product->id}"));

        $this->get(route('shop.details', $product))
            ->assertOk()
            ->assertSee('storage/selected-image.jpg');
    }

    public function test_the_cart_remains_visible_in_the_navigation_after_returning_to_the_index(): void
    {
        $product = $this->createProduct();

        $this->get(route('shop.add_to_cart', $product))
            ->assertRedirect(route('cart.index'));

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('cart-label">1</span>', false)
            ->assertSee('New Arrivals')
            ->assertSee(route('shop.add_to_wishlist', $product), false)
            ->assertSee(route('shop.details', $product), false)
            ->assertSee($product->name);
    }

    public function test_homepage_featured_products_and_category_tiles_use_store_data(): void
    {
        $product = $this->createProduct();
        $otherCategoryId = DB::table('categories')->insertGetId([
            'name' => 'Another Category',
            'slug' => 'another-category',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otherProduct = Product::create([
            'name' => 'Another Product',
            'slug' => 'another-product',
            'price' => 40,
            'sale' => 10,
            'count' => 2,
            'category_id' => $otherCategoryId,
        ]);
        $categoryUrl = route('shop.index', ['category' => 'test-category']);
        $otherCategoryUrl = route('shop.index', ['category' => 'another-category']);

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('Featured Products')
            ->assertSee($product->name)
            ->assertSee($otherProduct->name)
            ->assertSee(route('shop.details', $product), false)
            ->assertSee(route('shop.add_to_cart', $product), false)
            ->assertSee(route('shop.add_to_wishlist', $product), false)
            ->assertSee($categoryUrl, false)
            ->assertSee($otherCategoryUrl, false)
            ->assertDontSee('Nisi Ut Aliqu');

        $this->get($categoryUrl)
            ->assertOk()
            ->assertSee('Category Products')
            ->assertSee($product->name);
    }

    public function test_navigation_links_and_product_search_use_store_routes(): void
    {
        $product = $this->createProduct();

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee(route('shop.index') . '#about', false)
            ->assertSee(route('shop.index') . '#shop-collection', false)
            ->assertSee('pagination-centered', false)
            ->assertSee(route('wishlist.index'), false)
            ->assertSee(route('cart.index'), false)
            ->assertSee(route('shop.contact'), false)
            ->assertSee(route('shop.index', ['category' => 'test-category']), false)
            ->assertDontSee('about.html')
            ->assertDontSee('category.html')
            ->assertDontSee('Latest Blog')
            ->assertDontSee('blog-details.html')
            ->assertDontSee('client-logo')
            ->assertDontSee('logo-01.png')
            ->assertDontSee('Free Shipping Worldwide')
            ->assertDontSee('24/7 Customer Service')
            ->assertDontSee('Easy Return Policy');

        $this->get(route('shop.index', ['q' => 'Test Product']))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('value="Test Product"', false);

        $this->get(route('shop.contact'))
            ->assertOk()
            ->assertSee('Contact and Help')
            ->assertSee(route('wishlist.index'), false);
    }

    public function test_cart_quantity_can_be_updated_within_available_stock(): void
    {
        $product = $this->createProduct();
        $this->withSession(['cart' => [$product->id => 1]]);

        $this->patch(route('cart.update', $product), ['quantity' => 3])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('cart', [$product->id => 3]);
    }

    public function test_cart_quantity_is_displayed_as_text_instead_of_a_number_input(): void
    {
        $product = $this->createProduct();
        $this->withSession(['cart' => [$product->id => 1]]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('class="qty-number" aria-live="polite">1</span>', false)
            ->assertSee('type="hidden" name="quantity" value="1"', false)
            ->assertDontSee('type="number" name="quantity"', false);
    }

    public function test_wishlist_add_remove_and_navigation_count_work(): void
    {
        $product = $this->createProduct();

        $this->get(route('shop.add_to_wishlist', $product))
            ->assertRedirect(route('wishlist.index'));
        $this->get(route('shop.add_to_wishlist', $product))
            ->assertRedirect(route('wishlist.index'))
            ->assertSessionHas('wishlist', [$product->id]);

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('cart-label">1</span>', false);

        $this->delete(route('wishlist.destroy', $product))
            ->assertRedirect(route('wishlist.index'))
            ->assertSessionHas('wishlist', []);

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Your wishlist is empty.')
            ->assertDontSee($product->name);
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

    private function createImage(Product $product, string $imageName): int
    {
        return DB::table('imgs')->insertGetId([
            'imgName' => $imageName,
            'product_id' => $product->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
