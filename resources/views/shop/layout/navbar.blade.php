<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from demo.graygrids.com/themes/emart/ by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 06 Oct 2025 09:56:58 GMT -->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Ecommerce">
    <title>MAC Store</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{asset('shop-assets')}}/img/favicon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="{{asset('shop-assets')}}/css/bootstrap-select.min.css" type="text/css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/fonts/font-awesome.min.css" type="text/css">
    <!-- Line Icons CSS -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/fonts/line-icons/line-icons.css" type="text/css">
    <!-- Main Styles -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/css/main.css" type="text/css">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/extras/animate.css" type="text/css">
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/extras/owl.carousel.css" type="text/css">
    <link rel="stylesheet" href="{{asset('shop-assets')}}/extras/owl.theme.css" type="text/css">

    <!-- Modals Effects -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/extras/component.css" type="text/css">
    <!-- Rev Slider Css -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/extras/settings.css" type="text/css">
    <!-- Slick Slider -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/extras/slick.css" type="text/css">
    <link rel="stylesheet" href="{{asset('shop-assets')}}/extras/slick-theme.css" type="text/css">
    <!-- Nivo Lightbox Css -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/extras/nivo-lightbox.css" type="text/css">
    <!-- Color switcher CSS -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/css/color-switcher.css" type="text/css">
    <!-- Slicknav Css -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/css/slicknav.css" type="text/css">
    <!-- Responsive CSS Styles -->
    <link rel="stylesheet" href="{{asset('shop-assets')}}/css/responsive.css" type="text/css">

  </head>

  <body>
    <!-- Header Section Start -->
    <div class="header">

      <!-- Start Top Bar -->
      <div class="top-bar">
        <div class="container">
          <div class="row">
            <div class="col-md-4 col-sm-2">
              <div class="language-wrapper">
                <div class="box-language">
                  <form id="form-language">
                    <div class="btn-group toggle-wrap">
                      <span class="toggle">
                        <span><img src="{{asset('shop-assets')}}/img/language/flag-lang.png" alt="English" title="English" height="11" width="16"> English</span>
                        <span class="hidden">Language</span>
                      </span>
                      <ul style="display: none;" class="toggle_cont pull-right">
                        <li>
                        <button class="language-select selected" type="button" name="en-gb">
                        <img src="{{asset('shop-assets')}}/img/language/en-gb.png" alt="English" title="English" height="11" width="16">
                        English </button>
                        </li>
                        <li>
                        <button class="language-select" type="button" name="de-DE">
                        <img src="{{asset('shop-assets')}}/img/language/de-DE.png" alt="Deutsch" title="Deutsch" height="11" width="16">
                        Deutsch </button>
                        </li>
                        <li>
                        <button class="language-select" type="button" name="ru-ru">
                        <img src="{{asset('shop-assets')}}/img/language/ru-ru.png" alt="Русский" title="Русский" height="11" width="16">
                        Русский </button>
                        </li>
                      </ul>
                    </div>
                  </form>
                </div>
                <div class="box-currency">
                  <form method="post" id="form-currency">
                    <div class="btn-group toggle-wrap">
                      <span class="toggle">
                        $USD
                      </span>
                      <ul class="toggle_cont pull-right">
                        <li>
                        <button class="currency-select selected" type="button" name="USD">
                        $ USD </button>
                        </li>
                        <li>
                        <button class="currency-select" type="button" name="EUR">
                        € EUR
                        </button>
                        </li>
                        <li>
                        <button class="currency-select" type="button" name="GBP">
                        £ GBP </button>
                        </li>
                      </ul>
                    </div>
                  </form>
                </div>
                <a href="{{ route('shop.contact') }}"><i class="icon-envelope"></i> Contact Us</a>
              </div>
              <div class="clear"></div>
            </div>
            <div class="col-md-8 col-sm-10">
              <!-- shopping cart end -->
              <div class="search-area">
                <form method="GET" action="{{ route('shop.index') }}">
                  <div class="control-group">
                    <ul class="categories-filter animate-dropdown">
                      <li class="dropdown"> <a class="dropdown-toggle" data-toggle="dropdown" href="{{ route('shop.index') }}">Categories <span class="caret"></span></a>
                        <ul class="dropdown-menu animated fadeIn">
                          @forelse ($navCategories as $navCategory)
                            <li><a tabindex="-1" href="{{ route('shop.index', ['category' => $navCategory->slug]) }}">{{ $navCategory->name }}</a></li>
                          @empty
                            <li><a tabindex="-1" href="{{ route('shop.index') }}">All Products</a></li>
                          @endforelse
                        </ul>
                      </li>
                    </ul>
                    <input class="search-field" name="q" value="{{ $searchQuery ?? request('q') }}" placeholder="Search products..." aria-label="Search products">
                    <button class="search-button" type="submit" aria-label="Search"><i class="icon-magnifier"></i></button>
                  </div>
                </form>
              </div>

              <div class="shop-cart">
                <ul>
                  <li><a class="cart-icon cart-btn" href="{{ route('wishlist.index') }}"><span class="icon-heart"></span><span class="cart-label">{{ $wishlistCount }}</span></a></li>
                  <li>
                    <a href="{{ route('cart.index') }}" class="cart-icon cart-btn"><i class="icon-basket"></i><span class="cart-label">{{ $cartCount }}</span></a>
                    <div class="cart-box">
                      <div class="popup-container">
                        @forelse ($cartItems as $cartItem)
                          <div class="cart-entry">
                            <a href="{{ route('shop.details', $cartItem['product']) }}" class="image">
                              @if ($cartItem['image'])
                                <img src="{{ asset('storage/' . $cartItem['image']->imgName) }}" alt="{{ $cartItem['product']->name }}">
                              @else
                                <img src="{{ asset('shop-assets/img/products/product-menu-1.jpg') }}" alt="{{ $cartItem['product']->name }}">
                              @endif
                            </a>
                            <div class="content">
                              <a href="{{ route('shop.details', $cartItem['product']) }}" class="title">{{ $cartItem['product']->name }}</a>
                              <p class="quantity">Quantity: {{ $cartItem['quantity'] }}</p>
                              <span class="price">${{ number_format($cartItem['product']->price * $cartItem['quantity'], 2) }}</span>
                            </div>
                          </div>
                        @empty
                          <p>Your cart is empty.</p>
                        @endforelse
                        <div class="summary">
                          <div class="subtotal">Sub Total</div>
                          <div class="price-s">${{ number_format($cartSubtotal, 2) }}</div>
                        </div>
                        <div class="cart-buttons">
                            <a href="{{ route('cart.index') }}" class="btn btn-border-2">View Cart</a>
                            <a href="{{ route('shop.index') }}" class="btn btn-common">Continue Shopping</a>
                            <div class="clear"></div>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End Top Bar -->

      <!-- Start  Logo & Naviagtion  -->
      <nav class="navbar navbar-default" data-spy="affix" data-offset-top="50">
        <div class="container">
          <div class="row">
            <div class="navbar-header">
              <!-- Stat Toggle Nav Link For Mobiles -->
              <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                <i class="fa fa-bars"></i>
              </button>
              <a class="navbar-brand" href="{{ route('shop.index') }}">
                <img src="{{asset('shop-assets')}}/img/logo.png" alt="MAC Store">
              </a>
            </div>
            <div class="navbar-collapse collapse">
              <!-- Start Navigation List -->
              <ul class="nav navbar-nav navbar-right">
                <li><a href="{{ route('shop.index') }}">Home</a></li>
                <li><a href="{{ route('shop.index') }}#about">About</a></li>
                <li><a href="{{ route('shop.index') }}#shop-collection">Shop</a></li>
                <li>
                  <a href="{{ route('shop.index') }}">Categories <span class="caret"></span></a>
                  <ul class="dropdown">
                    @forelse ($navCategories as $navCategory)
                      <li><a href="{{ route('shop.index', ['category' => $navCategory->slug]) }}">{{ $navCategory->name }}</a></li>
                    @empty
                      <li><a href="{{ route('shop.index') }}">All Products</a></li>
                    @endforelse
                  </ul>
                </li>
                <li><a href="{{ route('wishlist.index') }}">Wishlist</a></li>
                <li><a href="{{ route('cart.index') }}">Cart</a></li>
                <li><a href="{{ route('shop.contact') }}">Contact</a></li>
              </ul>
              <!-- End Navigation List -->
            </div>
          </div>
        </div>
        <!-- End Header Logo & Naviagtion -->

        <!-- Mobile Menu Start -->
        <ul class="mobile-menu">
          <li><a href="{{ route('shop.index') }}">Home</a></li>
          <li><a href="{{ route('shop.index') }}#about">About</a></li>
          <li><a href="{{ route('shop.index') }}#shop-collection">Shop</a></li>
          <li>
            <a href="{{ route('shop.index') }}">Categories</a>
            <ul class="dropdown">
              @forelse ($navCategories as $navCategory)
                <li><a href="{{ route('shop.index', ['category' => $navCategory->slug]) }}">{{ $navCategory->name }}</a></li>
              @empty
                <li><a href="{{ route('shop.index') }}">All Products</a></li>
              @endforelse
            </ul>
          </li>
          <li><a href="{{ route('wishlist.index') }}">Wishlist</a></li>
          <li><a href="{{ route('cart.index') }}">Cart</a></li>
          <li><a href="{{ route('shop.contact') }}">Contact</a></li>
        </ul>
        <!-- Mobile Menu End -->
      </nav>
    </div>
