@extends('dashboard.layout.main');

@section('body')


<div class="col-lg-10 m-auto mt-4">
              <div class="card-style mb-30">
                <h6 class="mb-25">Category</h6>
                <form action="{{ isset($category) ? route('category.update',$category->id) : route('category.store')}}" method="POST" >
                    @csrf
                    @if (isset($category))
                      @method('put')
                    @endif
                  <div class="row">
                    <div class="col-4">
                      <div class="input-style-1">
                        @error('name')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Name</label>
                        <input type="text" placeholder="Name" value="{{isset($category) ? $category->name : ''}}" name="name" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->


                     <div class="col-6">
                      <div class="input-style-1">
                          @error('slug')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Slug</label>
                        <input type="test" placeholder="slug" value="{{isset($category) ? $category->slug : ''}}" name="slug" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->

                    <div class="col-12">
                      <button class="main-btn primary-btn btn-hover">
                       {{isset($category) ? 'update' : 'submit'}}
                      </button>
                    </div>
                  </div>
                  <!-- end row -->
                </form>
              </div>
              <!-- end card -->


            </div>



<div class="row m-5">
    <div class="col-lg-12">
        <div class="card-style mb-30">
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
                          <h6> # </h6>
                        </th>

                        <th class="lead-email">
                          <h6>Category Name</h6>
                        </th>
                          <th class="lead-email">
                          <h6> Slug </h6>
                        </th>
                         <th class="lead-email">
                          <h6> Number of Products </h6>
                        </th>

                      </tr>
                      <!-- end table row-->
                    </thead>
                    <tbody>
                        @foreach ($categories as $key=> $category)
                             <tr>
                             <td class="min-width">
                          <p><a href="#0">{{++$key}}</a></p>
                        </td>

                                <td class="min-width">
                          <div class="lead">
                            <div class="lead-text">
                              <p>{{$category['name']}}</p>
                            </div>
                          </div>
                        </td>
                        <td class="min-width">
                          <p>{{$category['slug']}}</a></p>
                        </td>

                        <td class="min-width">
                          <p></p>
                        </td>
                        <td>


                            <a href="{{route('category.edit' , $category['id'])}}">
                                <i class="lni lni-keyboard"></i>
                            </a>
                        </td>
                        <td>
                          <form class="action" action="{{route('category.destroy', $category['id'])}}" method="post">
                            @csrf
                            @method('delete')
                            <button class="text-danger">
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
