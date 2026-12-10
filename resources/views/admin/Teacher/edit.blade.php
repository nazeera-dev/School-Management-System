@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add New Teacher</h1>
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
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>First Name <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control"
                                                value="{{ old('name', $getRecord->name) }}" name="name" required
                                                placeholder="First Name">
                                            <div style="color:red;">{{ $errors->first('name') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Last Name <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control"
                                                value="{{ old('last_name', $getRecord->last_name) }}" name="last_name"
                                                required placeholder="Last Name">
                                            <div style="color:red;">{{ $errors->first('last_name') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Gender <span style="color: red;">*</span></label>
                                            <select class="form-control" required name="gender">
                                                <option value="">Select Gender</option>
                                                <option {{ old('gender', $getRecord->gender) ? 'selected' : '' }}
                                                    value="Male">Male</option>
                                                <option {{ old('gender', $getRecord->gender) ? 'selected' : '' }}
                                                    value="Female">Female</option>
                                                <option
                                                    {{ old('gender', $getRecord->nagenderme) ? 'selected' : '' }}value="Other">
                                                    Other</option>
                                            </select>
                                            <div style="color:red;">{{ $errors->first('gender') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Date of Birth <span style="color: red;">*</span></label>
                                            <input type="date" class="form-control" required
                                                value="{{ old('date_of_birth', $getRecord->date_of_birth) }}"
                                                name="date_of_birth" required>
                                            <div style="color:red;">{{ $errors->first('date_of_birth') }}</div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Date of Joining <span style="color: red;">*</span></label>
                                            <input type="date" class="form-control" required
                                                value="{{ old('admission_date', $getRecord->admission_date) }}"
                                                name="admission_date" required>
                                            <div style="color:red;">{{ $errors->first('admission_date') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Mobile Number <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control"
                                                value="{{ old('mobile_number', $getRecord->mobile_number) }}"
                                                name="mobile_number" placeholder="Mobile Number">
                                            <div style="color:red;">{{ $errors->first('mobile_number') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Marital Status <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control"
                                                value="{{ old('marital_status ', $getRecord->marital_status) }}"
                                                name="marital_status" placeholder="Marital Status" required>

                                            <div style="color:red;">{{ $errors->first('marital_status') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Profile Pic <span style="color: red;"></span></label>
                                            <input type="file" class="form-control" name="profile_pic">
                                            <div style="color:red;">{{ $errors->first('profile_pic') }}</div>
                                            @if (!empty($getRecord->getProfile()))
                                                <img src="{{ $getRecord->getProfile() }}"
                                                    style="width: 100auto;height:50px;">
                                            @endif
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Current Address<span style="color: red;">*</span></label>
                                            <textarea class="form-control" name="address" value="" placeholder="address">{{ old('address', $getRecord->address) }}</textarea>
                                            <div style="color:red;">{{ $errors->first('address') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Permanent Address <span style="color: red;">*</span></label>
                                            <textarea class="form-control" name="permanent_address" value="" placeholder="permanent_address">{{ old('address', $getRecord->permanent_address) }}</textarea>
                                            <div style="color:red;">{{ $errors->first('permanent_address') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Qualification <span style="color: red;"></span></label>
                                            <textarea class="form-control" name="qualification" value="" placeholder="qualification">{{ old('qualification', $getRecord->qualification) }}</textarea>
                                            <div style="color:red;">{{ $errors->first('qualification') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Work Experience <span style="color: red;"></span></label>
                                            <textarea class="form-control" name="work_experience" placeholder="work_experience">{{ old('work_experience', $getRecord->work_experience) }}</textarea>
                                            <div style="color:red;">{{ $errors->first('work_experience') }}</div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Note <span style="color: red;"></span></label>
                                            <textarea class="form-control" name="note" placeholder="note">{{ old('note', $getRecord->note) }}</textarea>
                                            <div style="color:red;">{{ $errors->first('note') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Status <span style="color: red;">*</span></label>
                                            <select class="form-control" required name="status">
                                                <option value="">Select Status</option>
                                                <option {{ old('status', $getRecord->status == 0 ? 'selected' : '') }}
                                                    value="0">Active</option>
                                                <option {{ old('status', $getRecord->status == 1 ? 'selected' : '') }}
                                                    value="1">InActive</option>
                                            </select>
                                            <div style="color:red;">{{ $errors->first('status') }}</div>
                                        </div>
                                    </div>





                                    <hr />

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Email <span style="color: red;">*</span></label>
                                                <input type="email" class="form-control" name="email"
                                                    value="{{ old('email', $getRecord->email) }}" required
                                                    placeholder="Email">
                                                <div style="color:red;">{{ $errors->first('email') }}</div>
                                            </div>

                                            <div class="form-group">
                                                <label>Password </label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="Password">
                                                <p>Do you want to change password so please add new password</p>
                                            </div>




                                        </div>



                                    </div>


                                </div><!-- /.card-body -->

                                <div class="card-footer  ">
                                    <button type="button" class="btn btn-success btn-lg"
                                        onclick="confirmUpdate(this.form)">
                                        Update
                                    </button>
                                         <a href="{{ url('admin/teacher/list') }}" class="btn btn-secondary btn-lg">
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
