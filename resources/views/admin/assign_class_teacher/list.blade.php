@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Assign Class Teacher ({{ $getRecord->total() }})</h1>
                    </div>
                    <div class="col-sm-6" style="text-align: right;">
                        <a href="{{ url('admin/assign_class_teacher/add') }}" class="btn btn-primary">Add New Assign Class
                            Teacher
                        </a>
                    </div>

                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card ">
                            <div class="card-header">
                                <h3 class="card-title">Search Assign Class Teacher</h3>
                            </div>
                            <form method="get" action="{{ url('admin/assign_class_teacher/list') }}">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label> </label>

                                            <input type="text" class="form-control"
                                                value="{{ old('search', request()->get('search')) }}" name="search"
                                                placeholder="Search by  teacher name, class name, etc.">

                                        </div>
                                        <div class="form-group col-md-4">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 24px;">Search</button>
                                            <a href="{{ url('admin/assign_class_teacher/list') }}" class="btn btn-success"
                                                style="margin-top: 24px;">Clear</a>
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label>Class Name</label>
                                            <select class="form-control" name="class_id">
                                                <option value="">Select Class</option>
                                                @foreach ($getClass as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ Request::get('class_id') == $value->id ? 'selected' : '' }}>
                                                        {{ $value->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>





                                        <div class="form-group col-md-2">
                                            <label>Status</label>
                                            <select class="form-control" name="status">
                                                <option value="">Select Status</option>
                                                <option value="100"
                                                    {{ Request::get('status') == '100' ? 'selected' : '' }}>Active</option>
                                                <option value="1"
                                                    {{ Request::get('status') == '1' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>





                                        <div class="form-group col-md-2">
                                            <label>Date</label>
                                            <input type="date" class="form-control" name="date"
                                                value="{{ Request::get('date') }}" placeholder="">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('admin/assign_class_teacher/list') }}" class="btn btn-success"
                                                style="margin-top: 30px;">Reset</a>

                                        </div>


                                    </div>
                                </div>
                            </form>
                        </div>



                        @include('layouts._message')


                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Assign CLass Teacher List</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body p-0">
                                @if ($getRecord->isEmpty())
                                    <div class="alert alert-warning text-center">
                                        <strong>No results found!</strong>
                                    </div>
                                @endif
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Class Name</th>
                                            <th>Teacher Name</th>
                                            <th>Status</th>
                                            <th>Email</th>
                                            <th>Created By</th>
                                            <th>Created Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($getRecord as $value)
                                            <tr>
                                                <td>{{ $value->id }}</td>
                                                <td>{{ $value->class_name }}</td>
                                                <td>{{ $value->teacher_name }} {{ $value->teacher_lastname }}</td>

                                                <td>{{ $value->status == 0 ? 'Active' : 'Inactive' }}</td>
                                                <td>{{ $value->teacher_email }}</td>
                                                <td>{{ $value->created_by_name }}</td>
                                                <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                                <td>
                                                    {{-- <a href="{{ url('admin/assign_class_teacher/edit/' . $value->id) }}"
                                                        class="btn btn-primary">Edit</a>
                                                    <a href="{{ url('admin/assign_class_teacher/edit_single/' . $value->id) }}"
                                                        class="btn btn-primary">Edit Single</a>
                                                    <a href="{{ url('admin/assign_class_teacher/delete/' . $value->id) }}"
                                                        class="btn btn-danger">Delete</a> --}}


                                                    <button type="button" class="btn btn-info btn-sm"
                                                        onclick="confirmAction('{{ url('admin/assign_class_teacher/edit/' . $value->id) }}', 'edit')">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>

                                                    <a href="{{ url('admin/assign_class_teacher/edit_single/' . $value->id) }}"
                                                        class="btn btn-primary btn-sm">Edit Single</a>


                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="confirmDelete('{{ url('admin/assign_class_teacher/delete/' . $value->id) }}')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div style="padding: 10px; float:right;">

                                    {!! $getRecord->appends(Request::except('page'))->links() !!}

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
@endsection
