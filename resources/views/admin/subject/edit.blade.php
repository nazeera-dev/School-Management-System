@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit New Subject</h1>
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
                                        <label>Subject Name</label>
                                        <input type="text" class="form-control" name="name"
                                            value="{{ $getRecord->name }}" required placeholder="Subject Name">
                                    </div>

                                    <div class="form-group">
                                        <label for="">Subject Type</label>
                                        <select class="form-control" name="type">
                                            <option value="">Select Type</option>
                                            <option {{ $getRecord->type == 'Theory' ? 'selected' : '' }} value="Theory">
                                                Theory</option>
                                            <option {{ $getRecord->type == 'Practical' ? 'selected' : '' }}
                                                value="Practical">Practical</option>
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label for="">Status</label>
                                        <select class="form-control" name="status">
                                            <option {{ $getRecord->status == '0' ? 'selected' : '' }} value="0">
                                                Active</option>
                                            <option {{ $getRecord->status == '1' ? 'selected' : '' }} value="1">
                                                Inactive</option>
                                        </select>
                                    </div>

                                </div><!-- /.card-body -->
                                <div class="card-footer   ">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmUpdate(this.form)">
                                        Update
                                    </button>
                                    <a href="{{ url('admin/subject/list') }}" class="btn btn-secondary btn-lg  ">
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
        function confirmUpdate(form) {
            Swal.fire({
                title: 'Confirm Update',
                text: "Are you sure you want to update this record?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745', // green for success
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, update it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
@endsection
