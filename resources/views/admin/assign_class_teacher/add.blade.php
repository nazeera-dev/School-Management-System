@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Assign New Class Teacher</h1>
                    </div>

                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <form method="post" action="">
                                {{ csrf_field() }}
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Class Name</label>
                                        <select class="form-control" name="class_id" required>
                                            <option value="">Select Class</option>
                                            @foreach ($getClass as $class)
                                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Teacher Name</label>
                                        @foreach ($getTeacher as $teacher)
                                            <div>
                                                <label style="font-weight: normal;">
                                                    <input type="checkbox" value="{{ $teacher->id }}" name="teacher_id[]">
                                                    {{ $teacher->name }} {{ $teacher->last_name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>




                                    <div class="form-group">
                                        <label for="">Status</label>
                                        <select class="form-control" name="status">
                                            <option value="0">Active</option>
                                            <option value="1">InActive</option>
                                        </select>
                                    </div>
                                </div><!-- /.card-body -->
                                <div class="card-footer ">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmSubmit(this.form)">
                                        <i class="fas fa-paper-plane"></i> Submit
                                    </button>
                                    <a href="{{ url('admin/assign_class_teacher/list') }}"
                                        class="btn btn-secondary btn-lg  ">
                                        <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </div>

                            </form>
                        </div>

                    </div>

                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmSubmit(form) {
            Swal.fire({
                title: 'Confirm Submission',
                text: "Are you sure you want to submit this form?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745', // green for success
                cancelButtonColor: '#6c757d', // gray
                confirmButtonText: 'Yes, submit',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
@endsection
