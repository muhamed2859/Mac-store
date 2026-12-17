<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->cart();
        $cartImages = session('cart_images', []);

        $items = collect();
        if ($cart !== []) {
            $items = Product::with('category', 'img')
                ->whereIn('id', array_keys($cart))
                ->get()
                ->map(fn (Product $product) => [
                    'product' => $product,
                    'quantity' => (int) $cart[$product->id],
                    'image' => $product->img->firstWhere('id', $cartImages[$product->id] ?? null)
                        ?? $product->img->first(),
                ]);
        }

        $total = $items->sum(
            fn (array $item) => $item['product']->price * $item['quantity']
        );

        return view('shop.pages.addToCart', compact('items', 'total'));
    }

    public function add(int $id)
    {
        $product = Product::findOrFail($id);
        $cart = $this->cart();
        $quantity = ($cart[$product->id] ?? 0) + 1;

        if ($quantity > $product->count) {
            return back()->withErrors([
                'quantity' => 'The requested quantity exceeds available stock.',
            ]);
        }

        $cart[$product->id] = $quantity;
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'image_id' => ['nullable', 'integer'],
        ]);

        $cart = $this->cart();
        $quantity = ($cart[$product->id] ?? 0) + $validated['quantity'];

        if ($quantity > $product->count) {
            return back()->withErrors([
                'quantity' => 'The requested quantity exceeds available stock.',
            ]);
        }

        $cart[$product->id] = $quantity;
        session(['cart' => $cart]);

        if (!empty($validated['image_id'])) {
            $imageIds = $product->img()->pluck('id')->all();
            if (in_array((int) $validated['image_id'], $imageIds, true)) {
                session(["cart_images.{$product->id}" => (int) $validated['image_id']]);
            }
        }

        return redirect()->back();
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['quantity'] > $product->count) {
            return back()->withErrors([
                'quantity' => 'The requested quantity exceeds available stock.',
            ]);
        }

        $cart = $this->cart();
        $cart[$product->id] = $validated['quantity'];
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function destroy(Product $product)
    {
        $cart = $this->cart();
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        $cartImages = session('cart_images', []);
        unset($cartImages[$product->id]);
        session(['cart_images' => $cartImages]);

        return redirect()->route('cart.index');
    }

    private function cart(): array
    {
        return array_filter(
            session('cart', []),
            fn ($quantity) => is_numeric($quantity) && (int) $quantity > 0
        );
    }
}
