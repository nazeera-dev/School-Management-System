@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add New Admin</h1>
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
                            <form method="post" action="" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" value="{{ old('name') }}" class="form-control"
                                            name="name" required placeholder="Name">
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" value="{{ old('email') }}" class="form-control"
                                            name="email" required placeholder="Email">
                                        <div style="color:red"> {{ $errors->first('email') }}</div>


                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" class="form-control" name="password" required
                                            placeholder="Password">
                                    </div>

                                    <div class="form-group  ">
                                        <label>Profile Pic <span style="color: red;"></span></label>
                                        <input type="file" class="form-control" name="profile_pic">
                                        <div style="color:red;">{{ $errors->first('profile_pic') }}</div>
                                    </div>




                                </div><!-- /.card-body -->

                                <div class="card-footer  ">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmSubmit(this.form)">
                                        <i class="fas fa-paper-plane"></i> Submit
                                    </button>
                                    <a href="{{ url('admin/admin/list') }}" class="btn btn-secondary btn-lg">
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
                text: "Are you sure you want to create an new admin?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745', // green for success
                cancelButtonColor: '#6c757d', // gray
                confirmButtonText: 'Yes, Create',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
@endsection
