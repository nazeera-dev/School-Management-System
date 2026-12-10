@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Change Password</h1>
                    </div>

                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- left column -->
                    @include('layouts._message')
                    <div class="col-md-12">
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <form method="post" action="">
                                {{ csrf_field() }}
                                <div class="card-body">
                                    <div class="  form-group">
                                        <label>Old Password</label>
                                        <input type="password" class="form-control" name="old_password" required
                                            placeholder="Old Password" id="old-password">
                                    </div>
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" class="form-control" name="new_password" required
                                            placeholder="New Password" id="new-password">
                                        <div class="d-flex justify-content-end  ">
                                            <input type="checkbox" class=" d-flex justify-content-endform-check-input mr-2"
                                                id="show-password" name="remember">
                                            <label class="form-check-label d-flex justify-content-end"
                                                for="show-password">Show Password</label>
                                        </div>
                                    </div>



                                </div><!-- /.card-body -->
                             <div class="card-footer ">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmSubmit(this.form)">
                                        <i class="fas fa-paper-plane"></i> Submit
                                    </button>

                                </div>
                            </form>
                        </div>

                        <script>
                            document.getElementById('show-password').addEventListener('change', function() {
                                var oldPasswordField = document.getElementById('old-password');
                                var newPasswordField = document.getElementById('new-password');

                                if (this.checked) {
                                    oldPasswordField.type = 'text';
                                    newPasswordField.type = 'text';
                                } else {
                                    oldPasswordField.type = 'password';
                                    newPasswordField.type = 'password';
                                }
                            });
                        </script>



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
