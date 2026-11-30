@extends('dashboard.layout.main')


@section('body')
<div class="row m-5">
    <div class="col-lg-12">
        <div class="card-style mb-30">
                  <a href="{{route('admin.create')}}" class="btn btn-primary mb-3">Add New Admin</a>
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
                          <h6>User</h6>
                        </th>
                        <th class="lead-email">
                          <h6>Email</h6>
                        </th>
                        <th class="lead-phone">
                          <h6>Phone No</h6>
                        </th>
                        <th class="lead-company">
                          <h6>Role</h6>
                        </th>
                        <th>
                          <h6>Action</h6>
                        </th>
                      </tr>
                      <!-- end table row-->
                    </thead>
                    <tbody>
                        @foreach ($admins as $admin)
<tr>
                        <td class="min-width">
                          <div class="lead">
                            <div class="lead-image">
                              <img src="{{asset('storage/' . $admin['img'])}}" alt="" />
                            </div>
                            <div class="lead-text">
                              <p>{{$admin['name']}}</p>
                            </div>
                          </div>
                        </td>
                        <td class="min-width">
                          <p><a href="#0">{{$admin['email']}}</a></p>
                        </td>
                        <td class="min-width">
                          <p>{{$admin['phone']}}</p>
                        </td>
                        <td class="min-width">
                          <p>{{$admin['role']}}</p>
                        </td>
                        <td>
                            <a href="{{route('admin.edit', $admin['id'])}}">
                                <i class="lni lni-keyboard"></i>
                            </a>
                        </td>
                        <td>
                          <form class="action" action="{{route('admin.destroy', $admin['id'])}}" method="post">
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

