@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Student List (Total:{{ $getRecord->total() }})</h1>
                    </div>
                    <div class="col-sm-6" style="text-align: right;">
                        <a href="{{ url('admin/student/add') }}" class="btn btn-primary">Add New Student</a>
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
                                <h3 class="card-title">Search Students </h3>
                            </div>
                            <form method="get" action="{{ url('admin/student/list') }}">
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
                                            <a href="{{ url('admin/student/list') }}" class="btn btn-success"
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
                                                <option {{ Request::get('status') == 'Active' ? 'selected' : '' }}
                                                    value="0">Active</option>
                                                <option {{ Request::get('status') == 'Inactive' ? 'selected' : '' }}
                                                    value="1">Inactive</option>
                                            </select>
                                        </div>



                                        <div class="form-group col-md-2">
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


                                        <div class="form-group col-md-2">
                                            <label>Religion</label>
                                            <select class="form-control" name="religion">
                                                <option value="">Select Religion</option>
                                                @foreach ($getReligions as $religion)
                                                    <option value="{{ $religion }}"
                                                        {{ Request::get('religion') == $religion ? 'selected' : '' }}>
                                                        {{ $religion }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label>Date of Birth </label>
                                            <input type="date" class="form-control" name="date_of_birth"
                                                value="{{ Request::get('date_of_birth') }}">
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label>Admission Date</label>
                                            <input type="date" class="form-control" name="admission_date"
                                                value="{{ Request::get('admission_date') }}">
                                        </div>

                                        <div class="form-group col-md-12  d-flex justify-content-end">
                                            <button class="btn btn-primary mr-2" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('admin/student/list') }}" class="btn btn-success"
                                                style="margin-top: 30px;">Reset</a>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>

                        @include('layouts._message')


                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">All Students </h3>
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
                                            <th>Student Name</th>
                                            <th>Parent Name</th>
                                            <th>Email</th>
                                            <th>Admission Number</th>
                                            <th>Roll Number</th>
                                            <th>Class</th>
                                            <th>Gender</th>
                                            <th>Date of Birth</th>

                                            <th>Religion</th>
                                            <th>Mobile Number</th>
                                            <th>Admission Date</th>
                                            <th>Blood Group</th>
                                            <th>Height</th>
                                            <th>Weight</th>
                                            <th>Status</th>
                                            <th>Created Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($getRecord as $value)
                                            <tr>
                                                <td>{{ $value->id }}</td>
                                                <td>
                                                    @if (!empty($value->getProfileDirect()))
                                                        <img src="{{ $value->getProfileDirect() }}"
                                                            style="height: 50px; width: 50px; border-radius: 50px;">
                                                    @endif
                                                </td>
                                                <td>{{ $value->name }} {{ $value->last_name }}</td>
                                                <td>{{ $value->parent_name }} {{ $value->parent_last_name }}</td>
                                                <td>{{ $value->email }}</td>
                                                <td>{{ $value->admission_number }}</td>
                                                <td>{{ $value->roll_number }}</td>
                                                <td>{{ $value->class_name }}</td>
                                                <td>{{ $value->gender }}</td>
                                                <td>
                                                    @if (!empty($value->date_of_birth))
                                                        <span class="no.wrap">
                                                            {{ date('d-m-Y', strtotime($value->date_of_birth)) }}
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>{{ $value->religion }}</td>
                                                <td>{{ $value->mobile_number }}</td>
                                                <td>{{ $value->admission_date }}</td>
                                                <td>{{ $value->blood_group }}</td>
                                                <td>{{ $value->height }}</td>
                                                <td>{{ $value->weight }}</td>
                                                <td>{{ $value->status == 0 ? 'Active' : 'Inactive' }}</td>

                                                <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                                <td style="min-width: 170px">
                                                    {{-- <a href="{{ url('admin/student/edit/' . $value->id) }}"
                                                        class="btn btn-primary btn-sm">Edit</a>
                                                    <a href="{{ url('admin/student/delete/' . $value->id) }}"
                                                        class="btn btn-danger btn-sm">Delete</a> --}}

                                                    <button type="button" class="btn btn-info btn-sm"
                                                        onclick="confirmAction('{{ url('admin/student/edit/' . $value->id) }}', 'edit')">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>


                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="confirmDelete('{{ url('admin/student/delete/' . $value->id) }}')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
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
@endsection
