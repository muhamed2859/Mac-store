@extends('dashboard.layout.main')


@section('body')

            <div class="col-lg-12 m-4">
              <div class="card-style mb-30">
                <h6 class="mb-25">Update Admin</h6>
                <form action="{{route('admin.update' , $admin['id'])}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                  <div class="row">
                    <div class="col-6">
                      <div class="input-style-1">
                        @error('name')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Name</label>
                        <input type="text" placeholder="Name" value="{{$admin['name']}}" name="name" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                    <div class="col-6">
                      <div class="input-style-1">
                         @error('email')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Email</label>
                        <input type="email" placeholder="Email" value="{{$admin['email']}}" name="email" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                     <div class="col-6">
                      <div class="input-style-1">
                          @error('phone')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Phone</label>
                        <input type="text" placeholder="Phone" value="{{$admin['phone']}}" name="phone" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->


                    <div class="col-6">
                      <div class="select-style-1">
                          @error('role')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Role</label>
                        <div class="select-position">
                          <select name="role">
                              <option @selected($admin['role'] == "Admin")>Admin</option>
                              <option @selected($admin['role'] == "SuperVisor")>SuperVisor</option>
                              <option @selected($admin['role'] == "Owner")>Owner</option>
                          </select>
                        </div>
                      </div>
                      <!-- end select -->
                    </div>
                    <!-- end col -->




                     <div class="col-6">
                      <div class="input-style-1">
                          @error('img')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Image</label>
                        <input type="file"  name="img" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->

                    <div class="col-12">
                      <button class="main-btn primary-btn btn-hover">
                        Submit Form
                      </button>
                    </div>
                  </div>
                  <!-- end row -->
                </form>
              </div>
              <!-- end card -->


            </div>
@endsection
