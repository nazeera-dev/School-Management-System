@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Parent List (Total:{{ $getRecord->total() }})</h1>
                    </div>
                    <div class="col-sm-6" style="text-align: right;">
                        <a href="{{ url('admin/parent/add') }}" class="btn btn-primary">Add New Parent</a>
                    </div>

                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">

                        <div class="card  ">
                            <div class="card-header">
                                <h3 class="card-title">Search Parent </h3>
                            </div>
                            <form method="get" action="{{ url('admin/parent/list') }}">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label> </label>
                                            <input type="text" class="form-control" value="{{ old('search') }}"
                                                name="search" placeholder="Search by name, email, gender, etc.">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 24px;">Search</button>
                                            <a href="{{ url('admin/parent/list') }}" class="btn btn-success"
                                                style="margin-top: 24px;">Clear</a>
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="row">

                                        <div class="form-group col-md-3">
                                            <label>Status</label>
                                            <select class="form-control" name="status">
                                                <option value="">Select Status</option>
                                                <option {{ Request::get('status') == 'Active' ? 'selected' : '' }}
                                                    value="0">Active</option>
                                                <option {{ Request::get('status') == 'Inactive' ? 'selected' : '' }}
                                                    value="1">Inactive</option>
                                            </select>
                                        </div>



                                        <div class="form-group col-md-3">
                                            <label>Gender</label>
                                            <select class="form-control" name="gender">
                                                <option value="">Select Gender</option>
                                                <option {{ Request::get('gender') == 'Male' ? 'selected' : '' }}
                                                    value="Male">Male</option>
                                                <option {{ Request::get('gender') == 'Female' ? 'selected' : '' }}
                                                    value="Female">Female</option>
                                                <option {{ Request::get('gender') == 'Other' ? 'selected' : '' }}
                                                    value="Other">Other</option>
                                            </select>
                                        </div>



                                        <div class="form-group col-md-3 d-flex justify-content-end">
                                            <button class="btn btn-primary mr-2" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('admin/parent/list') }}" class="btn btn-success"
                                                style="margin-top: 30px;">Reset</a>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>

                        @include('layouts._message')


                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Parent List</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body p-0" style="overflow:auto;">
                                @if ($getRecord->isEmpty())
                                    <div class="alert alert-warning text-center">
                                        <strong>No results found!</strong>
                                    </div>
                                @endif
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Profile Pic</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Gender</th>
                                            <th>Mobile Number</th>
                                            <th>Occupation</th>
                                            <th>Address</th>
                                            <th>Status</th>
                                            <th>Created Date</th>
                                            <th>Action</th>
                                        </tr>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($getRecord as $value)
                                            <tr>
                                                <td>{{ $value->id }}</td>
                                                <td>
                                                    @if (empty($value->getProfileDirect()))
                                                    @else
                                                        <img src="{{ $value->getProfileDirect() }}"
                                                            style="height: 50px; width:50px; border-radius: 50%;">
                                                    @endif
                                                </td>
                                                <td>{{ $value->name }} {{ $value->last_name }}</td>
                                                <td>{{ $value->email }}</td>
                                                <td>{{ $value->gender }}</td>
                                                <td>{{ $value->mobile_number }}</td>
                                                <td>{{ $value->occupation }}</td>
                                                <td>{{ $value->address }}</td>
                                                <td>{{ $value->status == 0 ? 'Active' : 'Inactive' }}</td>

                                                <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                                <td class="d-flex" style="min-width: 70px">
                                                    {{-- <a href="{{ url('admin/parent/edit/' . $value->id) }}"
                                                        class="btn btn-primary btn-sm" style="margin-right: 5px;">Edit</a>
                                                    <a href="{{ url('admin/parent/delete/' . $value->id) }}"
                                                        class="btn btn-danger btn-sm" style="margin-right: 5px;">Delete</a> --}}
                                                    <button type="button" class="btn btn-info btn-sm  "
                                                        style="margin-right:5px;"
                                                        onclick="confirmAction('{{ url('admin/parent/edit/' . $value->id) }}', 'edit')">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>


                                                    <button type="button" class="btn btn-danger btn-sm   "
                                                        style="margin-right:5px;"
                                                        onclick="confirmDelete('{{ url('admin/parent/delete/' . $value->id) }}')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>



                                                    <a href="{{ url('admin/parent/my_student/' . $value->id) }}"
                                                        class="btn  btn-primary  btn-sm"><i class="fas fa-users"></i>
                                                        Children</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div style="padding: 10px; float:right;">
                                    {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
                                </div>

                            </div>
                            <!-- /.card-body -->
                        </div>


                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
@endsection


@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(url) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>
    <script>
        function confirmAction(url, action) {
            let config = {
                title: '',
                text: '',
                icon: '',
                confirmButtonColor: '',
            };

            if (action === 'edit') {
                config.title = 'Edit Confirmation';
                config.text = 'Are you sure you want to edit this admin record?';
                config.icon = 'question';
                config.confirmButtonColor = '#17a2b8'; // info blue
            } else if (action === 'delete') {
                config.title = 'Delete Confirmation';
                config.text = 'This action cannot be undone. Do you really want to delete this admin?';
                config.icon = 'warning';
                config.confirmButtonColor = '#d33'; // red
            }

            Swal.fire({
                title: config.title,
                text: config.text,
                icon: config.icon,
                showCancelButton: true,
                confirmButtonText: 'Yes, continue',
                cancelButtonText: 'Cancel',
                confirmButtonColor: config.confirmButtonColor,
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>

    <script>
        function confirmView(url) {
            // Swal.fire({
            //     // title: 'View Students',
            //     // text: 'Do you want to view this parent’s student list?',
            //     // icon: 'info',
            //     // showCancelButton: true,
            //     // confirmButtonText: 'Yes, view',
            //     // cancelButtonText: 'Cancel',
            //     // confirmButtonColor: '#007bff', // blue for view
            //     // cancelButtonColor: '#6c757d'
            // }).then((result) => {
            //     if (result.isConfirmed) {
            //         window.location.href = url;
            //     }
            // });
        }
    </script>
@endsection
