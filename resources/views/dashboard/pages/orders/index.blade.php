@extends('dashboard.layout.main')

@section('body')
<section class="section">
  <div class="container-fluid">
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="title">
            <h2>Customer Orders</h2>
          </div>
        </div>
        <div class="col-md-6">
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Orders</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12">
        <div class="card-style mb-30">
          <div class="title d-flex flex-wrap justify-content-between align-items-center">
            <div class="left">
              <h6 class="text-medium mb-10">Orders</h6>
              <p class="text-sm text-gray">Orders submitted from the shopping cart</p>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table top-selling-table">
              <thead>
                <tr>
                  <th><h6 class="text-sm text-medium">Order</h6></th>
                  <th><h6 class="text-sm text-medium">Customer</h6></th>
                  <th><h6 class="text-sm text-medium">Delivery Address</h6></th>
                  <th><h6 class="text-sm text-medium">Items</h6></th>
                  <th><h6 class="text-sm text-medium">Total</h6></th>
                  <th><h6 class="text-sm text-medium">Payment</h6></th>
                  <th><h6 class="text-sm text-medium">Date</h6></th>
                  <th><h6 class="text-sm text-medium">Status</h6></th>
                </tr>
              </thead>
              <tbody>
                @forelse ($orders as $order)
                  <tr>
                    <td><p class="text-sm">#{{ $order->id }}</p></td>
                    <td>
                      <p class="text-sm">{{ $order->customer_name }}</p>
                      <p class="text-xs text-gray">{{ $order->phone }}</p>
                    </td>
                    <td><p class="text-sm">{{ $order->address }}</p></td>
                    <td>
                      @foreach ($order->items as $item)
                        <p class="text-sm">{{ $item->product_name }} × {{ $item->quantity }}</p>
                      @endforeach
                    </td>
                    <td><p class="text-sm">${{ number_format($order->total, 2) }}</p></td>
                    <td><p class="text-sm">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</p></td>
                    <td><p class="text-sm">{{ $order->created_at->format('M j, Y H:i') }}</p></td>
                    <td><span class="status-btn warning-btn">{{ ucfirst($order->status) }}</span></td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="text-center text-gray py-30">No customer orders yet.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="mt-20">
            {{ $orders->links() }}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
