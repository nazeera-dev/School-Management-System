@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Exam List (Total:{{ $getRecord->total() }})</h1>
                    </div>
                    <div class="col-sm-6" style="text-align: right;">
                        <a href="{{ url('admin/examinations/exam/add') }}" class="btn btn-primary">Add New Exam</a>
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
                            <form method="get" action="">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label>Exam Name</label>
                                            <input type="text" class="form-control" value="{{ Request::get('name') }}"
                                                name="name" placeholder="Exam Name">
                                        </div>


                                        <div class="form-group col-md-3">
                                            <label>Date</label>
                                            <input type="date" class="form-control" name="date"
                                                value="{{ Request::get('date') }}" placeholder="Date">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('admin/examinations/exam/list') }}" class="btn btn-success"
                                                style="margin-top: 30px;">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        @include('layouts._message')


                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">All Admin </h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Exam Name</th>
                                            <th>Note</th>

                                            <th>Created By</th>
                                            <th>Created date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($getRecord as $value)
                                            <tr>
                                                <td>{{ $value->id }}</td>
                                                <td>{{ $value->name }}</td>
                                                <td>{{ $value->note }}</td>
                                                <td>{{ $value->created_name }}</td>



                                                <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                                <td>
                                                    {{-- <a href="{{ url('admin/examinations/exam/edit/' . $value->id) }}"
                                                        class="btn btn-primary">Edit</a>
                                                    <a href="{{ url('admin/examinations/exam/delete/' . $value->id) }}"
                                                        class="btn btn-danger">Delete</a> <!-- Fixed the URL here --> --}}

                                                    <button type="button" class="btn btn-info btn-sm"
                                                        onclick="confirmAction('{{ url('admin/examinations/exam/edit/' . $value->id) }}', 'edit')">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>


                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="confirmDelete('{{ url('admin/examinations/exam/delete/' . $value->id) }}')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>

                                                    @if ($value->is_published == 0)
                                                        <a href="{{ url('admin/examinations/exam/publish/' . $value->id) }}"
                                                            class="btn btn-success   btn-sm "> <i class="fas fa-upload"></i>
                                                            Publish Result
                                                        </a>
                                                    @else
                                                        <a href="{{ url('admin/examinations/exam/unpublish/' . $value->id) }}"
                                                            class="btn btn-warning  btn-sm "> <i class="fas fa-ban"></i>
                                                            Unpublish Result
                                                        </a>
                                                    @endif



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
