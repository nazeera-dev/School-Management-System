@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Notice Board</h1>
                    </div>
                    <div class="col-sm-6" style="text-align: right;">
                        <a href="{{ url('admin/communicate/notice_board/add') }}" class="btn btn-primary">Add New Notice</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <!-- search -->
                        <div class="card  ">
                            <form method="get" action="">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label>Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title"
                                                value="{{ Request::get('title') }}">
                                        </div>



                                        <div class="form-group col-md-2">
                                            <label>Notice Date From</label>
                                            <input type="date" class="form-control" name="notice_date_from"
                                                value="{{ Request::get('notice_date_from') }}">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label>Notice Date To</label>
                                            <input type="date" class="form-control" name="notice_date_to"
                                                value="{{ Request::get('notice_date_to') }}">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label>Publish Date From</label>
                                            <input type="date" class="form-control" name="publish_date_from"
                                                value="{{ Request::get('publish_date_from') }}">
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label>Publish Date To</label>
                                            <input type="date" class="form-control" name="publish_date_to"
                                                value="{{ Request::get('publish_date_to') }}">
                                        </div>



                                        <div class="form-group col-md-2">
                                            <label>Message To</label>
                                            <select class="form-control" name="message_to">
                                                <option value="">Select</option>
                                                <option {{ Request::get('message_to') == 3 ? 'selected' : '' }}
                                                    value="3">Student</option>
                                                <option {{ Request::get('message_to') == 4 ? 'selected' : '' }}
                                                    value="4">Parent</option>
                                                <option {{ Request::get('message_to') == 2 ? 'selected' : '' }}
                                                    value="2">Teacher</option>
                                            </select>
                                        </div>


                                        <div class="form-group col-md-3">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 10px;">Search</button>
                                            <a href="{{ url('admin/communicate/notice_board') }}" class="btn btn-success"
                                                style="margin-top: 10px;">Reset</a>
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
                                            <th>Title</th>
                                            <th>Notice Date</th>
                                            <th>Publish Date</th>
                                            <th>Message To</th>

                                            <th>Created by</th>
                                            <th>Created Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($getRecord as $value)
                                            <tr>
                                                <td>{{ $value->id }}</td>
                                                <td>{{ $value->title }}</td>
                                                <td>{{ date('d-m-Y', strtotime($value->notice_date)) }}</td>
                                                <td>{{ date('d-m-Y', strtotime($value->publish_date)) }}</td>
                                                <td>
                                                    @foreach ($value->getMessage as $message)
                                                        @if ($message->message_to == 2)
                                                            <div>Teacher</div>
                                                        @elseif($message->message_to == 3)
                                                            <div>Student</div>
                                                        @elseif($message->message_to == 4)
                                                            <div>Parent</div>
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>{{ $value->created_by_name }}</td>
                                                <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>

                                                <td>
                                                    {{-- <a href="{{ url('admin/communicate/notice_board/edit/' . $value->id) }}"
                                                        class="btn btn-primary">
                                                        Edit
                                                    </a>

                                                    <a href="{{ url('admin/communicate/notice_board/delete/' . $value->id) }}"
                                                        class="btn btn-danger">
                                                        Delete
                                                    </a> --}}

                                                    <button type="button" class="btn btn-info btn-sm"
                                                        onclick="confirmAction('{{ url('admin/communicate/notice_board/edit/' . $value->id) }}', 'edit')">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>


                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="confirmDelete('{{ url('admin/communicate/notice_board/delete/' . $value->id) }}')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </td>


                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="100%">Record not found.</td>
                                            </tr>
                                        @endforelse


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
