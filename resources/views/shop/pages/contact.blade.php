@include('shop.layout.navbar')

<div class="page-header">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="breadcrumb">
          <a href="{{ route('shop.index') }}"><i class="icon-home"></i> Home</a>
          <span class="crumbs-spacer"><i class="fa fa-angle-double-right"></i></span>
          <span class="current">Contact</span>
          <h2 class="entry-title">Contact and Help</h2>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row">
      <div class="col-md-8 col-md-offset-2 text-center">
        <h2>How can we help?</h2>
        <p>Browse the catalog to find products, open any item for its details and availability, or save products to your wishlist for later.</p>
        <a href="{{ route('shop.index') }}" class="btn btn-common">Browse Products</a>
        <a href="{{ route('wishlist.index') }}" class="btn btn-border">View Wishlist</a>
        <a href="{{ route('cart.index') }}" class="btn btn-border">View Cart</a>
      </div>
    </div>
  </div>
</section>

@include('shop.layout.fotter')