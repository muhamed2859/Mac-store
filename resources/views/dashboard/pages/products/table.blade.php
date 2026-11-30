@extends('dashboard.layout.main')


@section('body')
<div class="row m-5">
    <div class="col-lg-12">
        <div class="card-style mb-30">
                  <a href="{{route('product.create')}}" class="btn btn-primary mb-3">Add Product</a>
                <h6 class="mb-10">Data Table</h6>
                <p class="text-sm mb-20">
                  For basic styling—light padding and only horizontal
                  dividers—use the class table.
                </p>
                <div class="table-wrapper table-responsive">
                  <table class="table">
                    <thead>
                      <tr>
                         <th class="lead-email">
                          <h6>Product</h6>
                        </th>
                           <th class="lead-email">
                          <h6>Name</h6>
                        </th>
                        <th class="lead-phone">
                          <h6>Slug</h6>
                        </th>
                        <th class="lead-phone">
                          <h6>Category</h6>
                        </th>
                        <th class="lead-email">
                          <h6>Price</h6>
                        </th>
                        <th class="lead-phone">
                          <h6>Sale</h6>
                        </th>

                        <th class="lead-company">
                          <h6>Count</h6>
                        </th>
                           <th class="lead-company">
                          <h6>Edit</h6>
                        </th>
                         </th>
                           <th class="lead-company">
                          <h6>Delete</h6>
                        </th>

                      </tr>
                      <!-- end table row-->
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
<tr>
                        <td class="min-width d-flex">
                            @foreach ($product['img'] as $img)
                          <div class="lead">
                            <div class="lead-image">
                              <img src="{{asset('storage/' . $img['imgName'])}}" alt="" />
                            </div>
                        </div>
                              @endforeach
                        </td>
                        <td>
                            <div class="lead-text">
                              <p>{{$product['name']}}</p>
                            </div>
                        </td>

                        <td class="min-width">
                          <p>{{$product['slug']}}</p>
                        </td>
                         <td class="min-width">
                          <p>{{$product['category']['name']}}</a></p>
                        </td>
                        <td class="min-width">
                          <p>{{$product['price']}}</a></p>
                        </td>
                        <td class="min-width">
                          <p>{{$product['sale']}}</p>
                        </td>

                        <td class="min-width">
                          <p>{{$product['count']}}</p>
                        </td>
                        <td>
                            <a href="{{route('product.edit', $product['id'])}}">
                                <i class="lni lni-keyboard"></i>
                            </a>
                        </td>
                        <td>
                          <form class="action" action="{{route('product.destroy', $product['id'])}}" method="post">
                            @csrf
                            @method('delete')
                            <button class="text-danger ">
                              <i class="lni lni-trash-can"></i>
                            </button>
                        </form>
                        </td>
                      </tr>

                        @endforeach


                    </tbody>
                  </table>
                  <!-- end table -->
                </div>
              </div>
              <!-- end card -->
            </div>
            <!-- end col -->
          </div>
@endsection

