@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Setting</h1>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        @include('layouts._message')

                        <div class="card card-primary">
                            <form method="post" action="" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="card-body">

                                    {{-- <div class="form-group">
                                        <label>Paypal Business Email</label>
                                        <input type="email" class="form-control" name="paypal_email"
                                            value="{{ $getRecord->paypal_email }}" required
                                            placeholder="Paypal Business Email">
                                    </div>

                                    <div class="form-group">
                                        <label>Stripe Public Key</label>
                                        <input type="text" class="form-control" name="stripe_key"
                                            value="{{ $getRecord->stripe_key }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Stripe Secret Key</label>
                                        <input type="text" class="form-control" name="stripe_secret"
                                            value="{{ $getRecord->stripe_secret }}">
                                    </div> --}}

                                    <div class="form-group">
                                        <label>Logo <span style="color: red;">*</span></label>
                                        <input type="file" class="form-control" name="logo">

                                        @if (!empty($getRecord) && !empty($getRecord->getLogo()))
                                            <img src="{{ $getRecord->getLogo() }}" style="width: auto; height: 50px;">
                                        @endif

                                    </div>

                                    <div class="form-group">
                                        <label>Favicon Icon <span style="color: red;">*</span></label>
                                        <input type="file" class="form-control" name="favicon_icon">
                                        @if (!empty($getRecord) && !empty($getRecord->getFavicon()))
                                            <img src="{{ $getRecord->getFavicon() }}" style="width: auto; height: 50px;">
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label>School Name</label>
                                        <input type="text" class="form-control" name="school_name"
                                            value="{{ $getRecord->school_name ?? '' }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Exam Description</label>
                                        <textarea class="form-control" name="exam_description"> {{ $getRecord->exam_description ?? '' }}</textarea>
                                    </div>

                                </div> <!-- /.card-body -->

                                <div class="card-footer ">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmSubmit(this.form)">
                                        <i class="fas fa-paper-plane"></i> Submit
                                    </button>
                                </div>

                            </form>
                        </div> <!-- /.card -->
                    </div> <!-- /.col -->
                </div> <!-- /.row -->
            </div> <!-- /.container-fluid -->
        </section>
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
