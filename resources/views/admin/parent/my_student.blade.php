@extends('layouts.app')

@section('content')


    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <a href="{{ url('admin/parent/list') }}" class="btn btn-secondary btn-lg float-right">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <h1>Parent Student List ({{ $getParent->name }} {{ $getParent->last_name }}) </h1>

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
                                <h3 class="card-title">Search Student </h3>
                            </div>
                            <form method="get" action="">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label>Student ID</label>
                                            <input type="text" class="form-control" value="{{ Request::get('id') }}"
                                                name="id" placeholder="Student ID">
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label>Name</label>
                                            <input type="text" class="form-control" value="{{ Request::get('name') }}"
                                                name="name" placeholder="Name">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label>Last Name</label>
                                            <input type="text" class="form-control"
                                                value="{{ Request::get('last_name') }}" name="last_name"
                                                placeholder="Last Name">
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label>Email</label>
                                            <input type="text" class="form-control" name="email"
                                                value="{{ Request::get('email') }}" placeholder="Email">
                                        </div>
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

                                        <div class="form-group col-md-3 d-flex justify-content-end">
                                            <button class="btn btn-primary mr-2" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('admin/parent/my_student/' . $parent_id) }}"
                                                class="btn btn-success" style="margin-top: 30px;">Reset</a>
                                        </div>



                                    </div>
                                </div>
                            </form>
                        </div>

                        @include('layouts._message')

                        @if (!empty($getSearchStudent))
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Student List</h3>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body p-0" style="overflow:auto;">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Profile Pic</th>
                                                <th>Student Name</th>
                                                <th>Email</th>
                                                <th>Class</th>
                                                <th>Parent Name</th>
                                                <th>Created Date</th>
                                                <th>Action</th>
                                            </tr>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($getSearchStudent as $value)
                                                <tr>
                                                    <td>{{ $value->id }}</td>
                                                    <td>
                                                        @if (!empty($value->getProfile()))
                                                            <img src="{{ $value->getProfile() }}"
                                                                style="height: 50px; width: 50px; border-radius: 50px;">
                                                        @endif
                                                    </td>
                                                    <td>{{ $value->name }} {{ $value->last_name }}</td>
                                                    <td>{{ $value->email }}</td>
                                                    <td>{{ $value->class_name }}</td>
                                                    <td>{{ $value->parent_name }}</td>


                                                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                                    <td style="min-width: 150px">
                                                        <a href="{{ url('admin/parent/assign_student_parent/' . $value->id . '/' . $parent_id) }}"
                                                            class="btn btn-primary btn-sm">Add Student to Parent</a>

                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                    <div style="padding: 10px; float:right;">
                                        {{-- {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!} --}}
                                    </div>

                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        @endif

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Parent Student list</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body p-0" style="overflow:auto;">
                                <div class="card-body p-0" style="overflow:auto;">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Profile Pic</th>
                                                <th>Student Name</th>

                                                <th>Email</th>
                                                <th>Class</th>
                                                <th>Parent Name</th>
                                                <th>Created Date</th>
                                                <th>Action</th>
                                            </tr>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse  ($getRecord as $value)
                                                <tr>
                                                    <td>{{ $value->id }}</td>
                                                    <td>
                                                        @if (!empty($value->getProfile()))
                                                            <img src="{{ $value->getProfile() }}"
                                                                style="height: 50px; width: 50px; border-radius: 50px;">
                                                        @endif
                                                    </td>
                                                    <td>{{ $value->name }} {{ $value->last_name }}</td>

                                                    <td>{{ $value->email }}</td>
                                                    <td>{{ $value->class_name }}</td>
                                                    <td>{{ $value->parent_name }}</td>


                                                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                                    <td style="min-width: 150px;">
                                                        {{-- <a href="{{ url('admin/parent/assign_student_parent_delete/' . $value->id) }}" class="btn btn-danger btn-sm">Delete</a> --}}
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="confirmDelete('{{ url('admin/parent/assign_student_parent_delete/' . $value->id) }}')">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </td>

                                                </tr>

                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center text-muted py-4">
                                                        <i class="fas fa-info-circle"></i> No students assigned as children
                                                        yet.
                                                    </td>
                                                </tr>
                                            @endforelse

                                        </tbody>
                                    </table>
                                    <div style="padding: 10px; float:right;">
                                        {{-- {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!} --}}
                                    </div>

                                </div>
                                <div style="padding: 10px; float:right;">
                                    {{-- {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!} --}}
                                </div>

                            </div>
                            <!-- /.card-body -->
                        </div>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 🔴 Simple Delete Confirmation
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

        // 🔵 General Action Confirmation (Edit / Delete)
        function confirmAction(url, action) {
            let config = {
                title: '',
                text: '',
                icon: '',
                confirmButtonColor: '',
            };

            if (action === 'edit') {
                config.title = 'Edit Confirmation';
                config.text = 'Are you sure you want to edit this record?';
                config.icon = 'question';
                config.confirmButtonColor = '#17a2b8'; // info blue
            } else if (action === 'delete') {
                config.title = 'Delete Confirmation';
                config.text = 'This action cannot be undone. Do you really want to delete this record?';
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

    @yield('script')
@endsection
