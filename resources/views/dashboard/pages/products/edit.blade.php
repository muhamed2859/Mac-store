@extends('dashboard.layout.main')


@section('body')

       <div class="col-lg-11 mt-4 m-auto">
              <div class="card-style mb-30">
                <h6 class="mb-25">Update Product </h6>
                <form action="{{route('product.update', $product->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                  <div class="row">
                    <div class="col-6">
                      <div class="input-style-1">
                        @error('name')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Name</label>
                        <input type="text" placeholder="Name" value="{{old('name' , $product->name)}}" name="name" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                    <div class="col-6">
                      <div class="input-style-1">
                         @error('slug')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Slug</label>
                        <input type="text" placeholder="slug" value="{{old('slug',$product->slug)}}" name="slug" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                     <div class="col-6">
                      <div class="input-style-1">
                          @error('price')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Pice</label>
                        <input type="text" placeholder="Price" value="{{old('price' , $product->price)}}" name="price" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                        <div class="col-6">
                      <div class="input-style-1">
                          @error('sale')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Sale</label>
                        <input type="text" placeholder="Sale" value="{{old('sale', $product->sale)}}" name="sale" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                        <div class="col-6">
                      <div class="input-style-1">
                          @error('count')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Count</label>
                        <input type="text" placeholder="count" value="{{old('count', $product->count)}}" name="count" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->

                     <div class="col-6">
                      <div class="select-style-1">
                          @error('category_id')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Category</label>
                        <div class="select-position col-4">
                          <select name="category_id">
                            @foreach ($cats as $cat)

                         <option @selected(old('category_id', $product->category_id) == $cat['id']) value="{{ $cat['id'] }}">
    {{ $cat['name'] }}</option>
  @endforeach
                        </select>
                        </div>
                      </div>
                      <!-- end select -->
                    </div>


       <div class="col-6 mb-4">
                 <div class="select-style-1">
        @error('img')
        <p class="text-danger">{{$message}}</p>
        @enderror

       <div class="d-flex flex-wrap gap-3 mb-3">
    @foreach($imgs as $img)
        <img src="{{ asset('storage/'.$img->imgName) }}" width="100" height="100" style="object-fit:cover">
    @endforeach
</div>

<input type="file" multiple name="img[]" class="bg-transparent" />
    </div>
</div>
                    <!-- end col -->

                    <div class="col-12">
                      <button class="main-btn primary-btn btn-hover">
                        Update Form
                      </button>
                    </div>
                  </div>
                  <!-- end row -->
                </form>
              </div>
              <!-- end card -->


            </div>
@endsection
