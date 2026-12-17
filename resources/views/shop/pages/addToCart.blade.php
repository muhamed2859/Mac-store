@include('shop.layout.navbar')

<style>
    .quantity-control {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .quantity-control .qty-number {
        min-width: 42px;
        padding: 7px 4px;
        border-radius: 4px;
        background: #f5f5f5;
        color: #333;
        text-align: center;
        font-weight: 600;
    }

    .quantity-control .qty-button {
        width: 32px;
        height: 32px;
        padding: 0;
        border: 1px solid #ddd;
        border-radius: 50%;
        background: #fff;
        color: #333;
        font-size: 18px;
        line-height: 1;
    }

    .quantity-control .qty-button:disabled {
        cursor: not-allowed;
        opacity: .45;
    }
</style>

<div id="content">
    <div class="container">
        <div class="row">
            <div class="header text-center">
                <h3 class="small-title">Shopping cart</h3>
                <p>Shopping cart-Checkout-Order complete</p>
            </div>
            @if (session('success'))
                <div class="col-md-12 alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="col-md-12 alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <div class="col-md-12">
                <div class="wishlist">
                    <div class="col-md-4 col-sm-4 text-center">
                        <p>Product</p>
                    </div>
                    <div class="col-md-2 col-sm-2">
                        <p>Price</p>
                    </div>
                    <div class="col-md-2 col-sm-2">
                        <p>Quantity</p>
                    </div>
                    <div class="col-md-2 col-sm-2">
                        <p>Total</p>
                    </div>
                    <div class="col-md-2 col-sm-2">
                        <p>Close</p>
                    </div>
                </div>
            </div>

            @forelse ($items as $item)
                @php($product = $item['product'])
                <div class="wishlist-entry clearfix cart-row" data-price="{{ $product->price }}">
                    <div class="col-md-4 col-sm-4">
                        <div class="cart-entry">
                            <a class="image" href="{{ route('shop.details', $product) }}">
                                @if ($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']->imgName) }}" alt="{{ $product->name }}">
                                @else
                                    <img src="{{ asset('shop-assets/img/products/product-menu-1.jpg') }}" alt="{{ $product->name }}">
                                @endif
                            </a>
                            <div class="cart-content">
                                <h4 class="title">{{ $product->name }}</h4>
                                <p>{{ $product->category->name ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 entry">
                        <div class="price">
                            $ {{ number_format($product->price, 2) }}
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 entry">
                        <form action="{{ route('cart.update', $product) }}" method="POST" class="quantity-control" data-maximum="{{ $product->count }}">
                            @csrf
                            @method('PATCH')
                            <button type="button" class="qty-button" data-delta="-1" aria-label="Decrease quantity" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                            <span class="qty-number" aria-live="polite">{{ $item['quantity'] }}</span>
                            <input type="hidden" name="quantity" value="{{ $item['quantity'] }}" class="qty-value">
                            <button type="button" class="qty-button" data-delta="1" aria-label="Increase quantity" {{ $item['quantity'] >= $product->count ? 'disabled' : '' }}>+</button>
                        </form>
                    </div>
                    <div class="col-md-2 col-sm-2 entry">
                        <div class="price">
                            $ <span class="row-total">{{ number_format($product->price * $item['quantity'], 2) }}</span>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 entry">
                        <form action="{{ route('cart.destroy', $product) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-close" aria-label="Remove {{ $product->name }}"><i class="icon-close"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-md-12 text-center">
                    <p>Your cart is empty.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-common">Continue Shopping</a>
                </div>
            @endforelse

            @if ($items->isNotEmpty())
                <div class="col-md-12 mt-30">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Delivery details</h4>
                            <form action="{{ route('orders.store') }}" method="POST">
                                @csrf
                                <div class="form-group mb-15">
                                    <label for="customer_name">Full name</label>
                                    <input id="customer_name" name="customer_name" type="text" class="form-control" value="{{ old('customer_name') }}" required maxlength="255">
                                </div>
                                <div class="form-group mb-15">
                                    <label for="phone">Phone number</label>
                                    <input id="phone" name="phone" type="tel" class="form-control" value="{{ old('phone') }}" required maxlength="30">
                                </div>
                                <div class="form-group mb-15">
                                    <label for="address">Delivery address</label>
                                    <textarea id="address" name="address" class="form-control" rows="3" required maxlength="2000">{{ old('address') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-common">Place order</button>
                            </form>
                        </div>
                        <div class="col-md-6 text-right">
                            <h4>Order summary</h4>
                            <p>Total: <strong>$ {{ number_format($total, 2) }}</strong></p>
                            <p>Payment: Cash on delivery</p>
                            <p>Your order will be listed as pending until it is processed.</p>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.quantity-control').forEach(function (form) {
        var quantityValue = form.querySelector('.qty-value');
        var quantityDisplay = form.querySelector('.qty-number');

        form.querySelectorAll('.qty-button').forEach(function (button) {
            button.addEventListener('click', function () {
                var quantity = Number(quantityValue.value) + Number(button.dataset.delta);
                var maximum = Number(form.dataset.maximum);

                if (quantity >= 1 && quantity <= maximum) {
                    quantityValue.value = quantity;
                    quantityDisplay.textContent = quantity;
                    form.requestSubmit();
                }
            });
        });
    });
</script>

@include('shop.layout.fotter')
