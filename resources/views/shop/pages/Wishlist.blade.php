@include('shop.layout.navbar')

<div id="content">
    <div class="container">
        <div class="row">
            <div class="header text-center">
                <h3 class="small-title">Wishlist</h3>
                <p>Products you saved for later</p>
            </div>

            @if ($products->isNotEmpty())
                <div class="col-md-12">
                    <div class="wishlist">
                        <div class="col-md-4 col-sm-4 text-center">
                            <p>Product</p>
                        </div>
                        <div class="col-md-2 col-sm-2">
                            <p>Price</p>
                        </div>
                        <div class="col-md-2 col-sm-2">
                            <p>Stock status</p>
                        </div>
                        <div class="col-md-2 col-sm-2">
                            <p>Add to cart</p>
                        </div>
                        <div class="col-md-2 col-sm-2">
                            <p>Remove</p>
                        </div>
                    </div>
                </div>

                @foreach ($products as $product)
                    <div class="col-md-12">
                        <div class="wishlist-entry clearfix">
                            <div class="col-md-4 col-sm-4">
                                <div class="cart-entry">
                                    <a class="image" href="{{ route('shop.details', $product) }}">
                                        @if ($product->img->isNotEmpty())
                                            <img src="{{ asset('storage/' . $product->img->first()->imgName) }}" alt="{{ $product->name }}">
                                        @else
                                            <img src="{{ asset('shop-assets/img/products/product-menu-1.jpg') }}" alt="{{ $product->name }}">
                                        @endif
                                    </a>
                                    <div class="cart-content">
                                        <h4 class="title">
                                            <a href="{{ route('shop.details', $product) }}">{{ $product->name }}</a>
                                        </h4>
                                        <p>{{ $product->category->name ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 entry">
                                <div class="price">${{ number_format($product->price, 2) }}</div>
                            </div>
                            <div class="col-md-2 col-sm-2 entry">
                                @if ($product->count > 0)
                                    <span class="instock">In stock</span>
                                @else
                                    <span class="stock">Out of stock</span>
                                @endif
                            </div>
                            <div class="col-md-2 col-sm-2 entry">
                                @if ($product->count > 0)
                                    <a class="btn btn-common" href="{{ route('shop.add_to_cart', $product->id) }}">
                                        <i class="icon-basket"></i> Add to Cart
                                    </a>
                                @else
                                    <button class="btn btn-common" type="button" disabled>Out of stock</button>
                                @endif
                            </div>
                            <div class="col-md-2 col-sm-2 entry">
                                <form action="{{ route('wishlist.destroy', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-close" aria-label="Remove {{ $product->name }} from wishlist">
                                        <i class="icon-close"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-md-12 text-center">
                    <p>Your wishlist is empty.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-common">Continue Shopping</a>
                </div>
            @endif
        </div>
    </div>
</div>

@include('shop.layout.fotter')
