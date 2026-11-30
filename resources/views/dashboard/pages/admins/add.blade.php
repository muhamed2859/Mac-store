@extends('dashboard.layout.main')


@section('body')

            <div class="col-lg-12 m-4">
              <div class="card-style mb-30">
                <h6 class="mb-25">Admin Data</h6>
                <form action="{{route('admin.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                  <div class="row">
                    <div class="col-6">
                      <div class="input-style-1">
                        @error('name')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Name</label>
                        <input type="text" placeholder="Name" value="{{old('name')}}" name="name" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                    <div class="col-6">
                      <div class="input-style-1">
                         @error('email')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Email</label>
                        <input type="email" placeholder="Email" value="{{old('email')}}" name="email" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                     <div class="col-6">
                      <div class="input-style-1">
                          @error('phone')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Phone</label>
                        <input type="text" placeholder="Phone" value="{{old('phone')}}" name="phone" class="bg-transparent" />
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
                              <option @selected(old('role') == "Admin")>Admin</option>
                              <option @selected(old('role') == "SuperVisor")>SuperVisor</option>
                              <option @selected(old('role') == "Owner")>Owner</option>
                          </select>
                        </div>
                      </div>
                      <!-- end select -->
                    </div>
                    <!-- end col -->

                                       <div class="col-12">
                      <div class="input-style-1">
                          @error('password')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Password</label>
                        <input type="password"  placeholder="Password" name="password" class="bg-transparent" />
                      </div>
                    </div>
                    <!-- end col -->
                       <div class="col-12">
                      <div class="input-style-1">
                          @error('confirm')
                        <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label>Confirm</label>
                        <input type="password"  placeholder="Confirm" name="confirm" class="bg-transparent" />
                      </div>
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
