<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('items')
            ->latest()
            ->paginate(10);

        return view('dashboard.pages.orders.index', compact('orders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
        ]);

        $cart = array_filter(
            session('cart', []),
            fn ($quantity, $productId) => ctype_digit((string) $productId)
                && is_numeric($quantity)
                && (int) $quantity > 0,
            ARRAY_FILTER_USE_BOTH
        );

        if ($cart === []) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $order = DB::transaction(function () use ($cart, $validated): Order {
            $products = Product::query()
                ->whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'One or more products in your cart are no longer available.',
                ]);
            }

            foreach ($cart as $productId => $quantity) {
                if ((int) $quantity > $products->get($productId)->count) {
                    throw ValidationException::withMessages([
                        'cart' => 'There is not enough stock for ' . $products->get($productId)->name . '.',
                    ]);
                }
            }

            $total = 0;
            foreach ($cart as $productId => $quantity) {
                $total += $products->get($productId)->price * (int) $quantity;
            }

            $order = Order::create([
                ...$validated,
                'payment_method' => 'cash_on_delivery',
                'status' => 'pending',
                'total' => $total,
            ]);

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                $quantity = (int) $quantity;
                $subtotal = $product->price * $quantity;

                $product->decrement('count', $quantity);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);
            }

            return $order;
        });

        $request->session()->forget(['cart', 'cart_images']);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Order #' . $order->id . ' was placed successfully.');
    }
}
