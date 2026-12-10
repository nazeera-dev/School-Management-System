@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add New Marks Grade</h1>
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
                                        <input type="text" value="{{ old('name') }}" class="form-control"
                                            name="name" required placeholder="Name">
                                    </div>
                                    <div class="form-group">
                                        <label>Minimum Marks</label>
                                        <input type="number" class="form-control" value="{{ old('percent_from') }}"
                                            name="percent_from" required placeholder="Min">
                                    </div>

                                    <div class="form-group">
                                        <label>Maximum Marks</label>
                                        <input type="number" class="form-control" value="{{ old('percent_to') }}"
                                            name="percent_to" required placeholder="Max">
                                    </div>



                                </div><!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmSubmit(this.form)">
                                        <i class="fas fa-paper-plane"></i> Submit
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
