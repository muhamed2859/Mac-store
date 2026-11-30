<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

        View::composer('shop.layout.navbar', function ($view) {
            $cart = array_filter(
                session('cart', []),
                fn ($quantity) => is_numeric($quantity) && (int) $quantity > 0
            );
            $cartImages = session('cart_images', []);
            $navCategories = category::query()
                ->whereHas('product')
                ->orderBy('name')
                ->get(['id', 'name', 'slug']);

            $cartItems = collect();
            if ($cart !== []) {
                $cartItems = Product::with('img')
                    ->whereIn('id', array_keys($cart))
                    ->get()
                    ->map(fn ($product) => [
                        'product' => $product,
                        'quantity' => (int) $cart[$product->id],
                        'image' => $product->img->firstWhere('id', $cartImages[$product->id] ?? null)
                            ?? $product->img->first(),
                    ]);
            }

            $view->with([
                'cartItems' => $cartItems,
                'cartCount' => array_sum(array_map('intval', $cart)),
                'cartSubtotal' => $cartItems->sum(
                    fn ($item) => $item['product']->price * $item['quantity']
                ),
                'wishlistCount' => count(array_filter(
                    session('wishlist', []),
                    fn ($id) => is_numeric($id) && (int) $id > 0
                )),
                'navCategories' => $navCategories,
            ]);
        });
    }
}
