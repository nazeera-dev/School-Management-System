@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Marks Grade</h1>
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
                                        <label>Grade Name</label>
                                        <input type="text" value="{{ old('name', $getRecord->name) }}"
                                            class="form-control" name="name" required placeholder="Name">
                                    </div>
                                    <div class="form-group">
                                        <label>Percent From</label>
                                        <input type="number" class="form-control"
                                            value="{{ old('percent_from', $getRecord->percent_from) }}" name="percent_from"
                                            required placeholder="">
                                    </div>

                                    <div class="form-group">
                                        <label>Percent To</label>
                                        <input type="number" class="form-control"
                                            value="{{ old('percent_to', $getRecord->percent_to) }}" name="percent_to"
                                            required placeholder="">
                                    </div>



                                </div><!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmUpdate(this.form)">
                                        Update
                                    </button>
                                    <a href="{{ url('admin/examinations/marks_grade') }}" class="btn btn-secondary btn-lg">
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
