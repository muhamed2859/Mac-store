@extends('dashboard.layout.main')

@section('body')
<section class="section">
  <div class="container-fluid">
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="title">
            <h2>Inventory Dashboard</h2>
          </div>
        </div>
        <div class="col-md-6">
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Overview</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
      <p class="text-sm text-gray mb-20">Catalog snapshot for {{ $today->format('F j, Y') }}</p>
    </div>

    <div class="row">
      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
          <div class="icon purple"><i class="lni lni-cart-full"></i></div>
          <div class="content">
            <h6 class="mb-10">Products</h6>
            <h3 class="text-bold mb-10">{{ number_format($productCount) }}</h3>
            <p class="text-sm text-gray">In your catalog</p>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
          <div class="icon success"><i class="lni lni-layers"></i></div>
          <div class="content">
            <h6 class="mb-10">Units in Stock</h6>
            <h3 class="text-bold mb-10">{{ number_format($stockCount) }}</h3>
            <p class="text-sm text-gray">Across all products</p>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
          <div class="icon primary"><i class="lni lni-grid-alt"></i></div>
          <div class="content">
            <h6 class="mb-10">Categories</h6>
            <h3 class="text-bold mb-10">{{ number_format($categoryCount) }}</h3>
            <p class="text-sm text-gray">Product categories</p>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
          <div class="icon orange"><i class="lni lni-warning"></i></div>
          <div class="content">
            <h6 class="mb-10">Need Restocking</h6>
            <h3 class="text-bold mb-10">{{ number_format($lowStockCount) }}</h3>
            <p class="text-sm text-gray">5 or fewer units remaining</p>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-7">
        <div class="card-style mb-30">
          <div class="title d-flex flex-wrap justify-content-between">
            <div class="left">
              <h6 class="text-medium mb-10">Products Added</h6>
              <p class="text-sm text-gray">New catalog entries by month</p>
            </div>
            <div class="right text-sm text-gray">
              {{ $today->copy()->startOfMonth()->subMonths(11)->format('M Y') }} - {{ $today->format('M Y') }}
            </div>
          </div>
          <div class="chart">
            <canvas id="Chart1" style="width: 100%; height: 320px;"></canvas>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card-style mb-30">
          <div class="title">
            <h6 class="text-medium mb-10">Units by Category</h6>
            <p class="text-sm text-gray">Current inventory quantity</p>
          </div>
          <div class="chart">
            <canvas id="Chart2" style="width: 100%; height: 320px;"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-5">
        <div class="card-style mb-30">
          <div class="title d-flex flex-wrap justify-content-between align-items-center">
            <div class="left">
              <h6 class="text-medium mb-10">Inventory Status</h6>
              <p class="text-sm text-gray">Based on current product quantities</p>
            </div>
          </div>
          <div class="chart">
            <canvas id="Chart4" style="width: 100%; height: 320px;"></canvas>
          </div>
          <div class="mt-20">
            <p class="text-sm mb-10">Healthy stock: {{ number_format($chartData['stockCounts'][0]) }} products</p>
            <p class="text-sm mb-10">Low stock: {{ number_format($chartData['stockCounts'][1]) }} products</p>
            <p class="text-sm">Out of stock: {{ number_format($chartData['stockCounts'][2]) }} products</p>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="card-style mb-30">
          <div class="title d-flex flex-wrap justify-content-between align-items-center">
            <div class="left">
              <h6 class="text-medium mb-10">Catalog Activity</h6>
              <p class="text-sm text-gray">Products added and last updated by month</p>
            </div>
          </div>
          <div class="chart">
            <div id="legend3">
              <ul class="legend3 d-flex flex-wrap align-items-center mb-30">
                <li>
                  <div class="d-flex">
                    <span class="bg-color primary-bg"></span>
                    <div class="text"><p class="text-sm text-dark">Products added</p></div>
                  </div>
                </li>
                <li>
                  <div class="d-flex">
                    <span class="bg-color purple-bg"></span>
                    <div class="text"><p class="text-sm text-dark">Products updated</p></div>
                  </div>
                </li>
              </ul>
            </div>
            <canvas id="Chart3" style="width: 100%; height: 320px;"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12">
        <div class="card-style mb-30">
          <div class="title d-flex flex-wrap justify-content-between align-items-center">
            <div class="left">
              <h6 class="text-medium mb-10">Product Catalog</h6>
              <p class="text-sm text-gray">Current products as of {{ $today->format('F j, Y') }}</p>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table top-selling-table">
              <thead>
                <tr>
                  <th><h6 class="text-sm text-medium">Product</h6></th>
                  <th class="min-width"><h6 class="text-sm text-medium">Category</h6></th>
                  <th class="min-width"><h6 class="text-sm text-medium">Price</h6></th>
                  <th class="min-width"><h6 class="text-sm text-medium">In Stock</h6></th>
                  <th class="min-width"><h6 class="text-sm text-medium">Last Updated</h6></th>
                </tr>
              </thead>
              <tbody>
                @forelse ($products->take(8) as $product)
                  <tr>
                    <td>
                      <div class="product">
                        <div class="image">
                          @if ($product->img->isNotEmpty())
                            <img src="{{ asset('storage/' . $product->img->first()->imgName) }}" alt="{{ $product->name }}">
                          @else
                            <span class="text-gray" aria-label="No product photo"><i class="lni lni-image"></i></span>
                          @endif
                        </div>
                        <p class="text-sm">{{ $product->name }}</p>
                      </div>
                    </td>
                    <td><p class="text-sm">{{ $product->category->name ?? 'Uncategorized' }}</p></td>
                    <td><p class="text-sm">${{ number_format($product->price, 2) }}</p></td>
                    <td>
                      @if ($product->count <= 0)
                        <span class="status-btn close-btn">Out of stock</span>
                      @elseif ($product->count <= 5)
                        <span class="status-btn warning-btn">{{ number_format($product->count) }} left</span>
                      @else
                        <p class="text-sm">{{ number_format($product->count) }}</p>
                      @endif
                    </td>
                    <td><p class="text-sm">{{ $product->updated_at->format('M j, Y') }}</p></td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center text-gray py-30">No products have been added yet.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<script>
  window.dashboardChartData = @json($chartData);
</script>
@endsection
