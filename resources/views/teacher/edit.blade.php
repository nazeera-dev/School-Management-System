@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Student Details</h1>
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
                        <div class="card card-primary">
                            <!-- 🟢 Make sure action URL points to update route -->
                            <form method="post" action="{{ url('teacher/student/update/' . $getRecord->id) }}"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="card-body">
                                    <div class="row">
                                        <!-- ✅ First Name -->
                                        <div class="form-group col-md-6">
                                            <label>First Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name"
                                                value="{{ old('name', $getRecord->name) }}" required
                                                placeholder="First Name">
                                            <div class="text-danger">{{ $errors->first('name') }}</div>
                                        </div>

                                        <!-- ✅ Last Name -->
                                        <div class="form-group col-md-6">
                                            <label>Last Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="last_name"
                                                value="{{ old('last_name', $getRecord->last_name) }}" required
                                                placeholder="Last Name">
                                            <div class="text-danger">{{ $errors->first('last_name') }}</div>
                                        </div>

                                        <!-- ✅ Admission Number -->
                                        <div class="form-group col-md-6">
                                            <label>Admission Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="admission_number"
                                                value="{{ old('admission_number', $getRecord->admission_number) }}" required
                                                placeholder="Admission Number">
                                            <div class="text-danger">{{ $errors->first('admission_number') }}</div>
                                        </div>

                                        <!-- ✅ Roll Number -->
                                        <div class="form-group col-md-6">
                                            <label>Roll Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="roll_number"
                                                value="{{ old('roll_number', $getRecord->roll_number) }}"
                                                placeholder="Roll Number">
                                            <div class="text-danger">{{ $errors->first('roll_number') }}</div>
                                        </div>

                                        <!-- ✅ Class -->
                                        <div class="form-group col-md-6">
                                            <label>Class <span class="text-danger">*</span></label>
                                            <select class="form-control" name="class_id" required>
                                                <option value="">Select Class</option>
                                                @foreach ($getClass as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ old('class_id', $getRecord->class_id) == $value->id ? 'selected' : '' }}>
                                                        {{ $value->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger">{{ $errors->first('class_id') }}</div>
                                        </div>

                                        <!-- ✅ Gender -->
                                        <div class="form-group col-md-6">
                                            <label>Gender <span class="text-danger">*</span></label>
                                            <select class="form-control" name="gender" required>
                                                <option value="">Select Gender</option>
                                                <option value="Male"
                                                    {{ old('gender', $getRecord->gender) == 'Male' ? 'selected' : '' }}>
                                                    Male</option>
                                                <option value="Female"
                                                    {{ old('gender', $getRecord->gender) == 'Female' ? 'selected' : '' }}>
                                                    Female</option>
                                                <option value="Other"
                                                    {{ old('gender', $getRecord->gender) == 'Other' ? 'selected' : '' }}>
                                                    Other</option>
                                            </select>
                                            <div class="text-danger">{{ $errors->first('gender') }}</div>
                                        </div>

                                        <!-- ✅ Date of Birth -->
                                        <div class="form-group col-md-6">
                                            <label>Date of Birth <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="date_of_birth"
                                                value="{{ old('date_of_birth', $getRecord->date_of_birth) }}" required>
                                            <div class="text-danger">{{ $errors->first('date_of_birth') }}</div>
                                        </div>

                                        <!-- ✅ Religion -->
                                        <div class="form-group col-md-6">
                                            <label>Religion <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="religion"
                                                value="{{ old('religion', $getRecord->religion) }}" placeholder="Religion">
                                            <div class="text-danger">{{ $errors->first('religion') }}</div>
                                        </div>

                                        <!-- ✅ Mobile -->
                                        <div class="form-group col-md-6">
                                            <label>Mobile Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="mobile_number"
                                                value="{{ old('mobile_number', $getRecord->mobile_number) }}"
                                                placeholder="Mobile Number">
                                            <div class="text-danger">{{ $errors->first('mobile_number') }}</div>
                                        </div>

                                        <!-- ✅ Admission Date -->
                                        <div class="form-group col-md-6">
                                            <label>Admission Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="admission_date"
                                                value="{{ old('admission_date', $getRecord->admission_date) }}" required>
                                            <div class="text-danger">{{ $errors->first('admission_date') }}</div>
                                        </div>

                                        <!-- ✅ Profile Picture -->
                                        <div class="form-group col-md-6">
                                            <label>Profile Picture</label>
                                            <input type="file" class="form-control" name="profile_pic">
                                            <div class="text-danger">{{ $errors->first('profile_pic') }}</div>
                                            @if (!empty($getRecord->getProfile()))
                                                <img src="{{ $getRecord->getProfile() }}"
                                                    style="height:60px; margin-top:5px;">
                                            @endif
                                        </div>

                                        <!-- ✅ Blood Group -->
                                        <div class="form-group col-md-6">
                                            <label>Blood Group <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="blood_group"
                                                value="{{ old('blood_group', $getRecord->blood_group) }}"
                                                placeholder="Blood Group">
                                            <div class="text-danger">{{ $errors->first('blood_group') }}</div>
                                        </div>

                                        <!-- ✅ Height -->
                                        <div class="form-group col-md-6">
                                            <label>Height <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="height"
                                                value="{{ old('height', $getRecord->height) }}" placeholder="Height">
                                            <div class="text-danger">{{ $errors->first('height') }}</div>
                                        </div>

                                        <!-- ✅ Weight -->
                                        <div class="form-group col-md-6">
                                            <label>Weight</label>
                                            <input type="text" class="form-control" name="weight"
                                                value="{{ old('weight', $getRecord->weight) }}" placeholder="Weight">
                                            <div class="text-danger">{{ $errors->first('weight') }}</div>
                                        </div>

                                        <!-- ✅ Status -->
                                        <div class="form-group col-md-6">
                                            <label>Status <span class="text-danger">*</span></label>
                                            <select class="form-control" name="status" required>
                                                <option value="">Select Status</option>
                                                <option value="0"
                                                    {{ old('status', $getRecord->status) == 0 ? 'selected' : '' }}>Active
                                                </option>
                                                <option value="1"
                                                    {{ old('status', $getRecord->status) == 1 ? 'selected' : '' }}>Inactive
                                                </option>
                                            </select>
                                            <div class="text-danger">{{ $errors->first('status') }}</div>
                                        </div>
                                    </div>

                                    <hr />

                                    <!-- ✅ Email + Password -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Email <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" name="email"
                                                    value="{{ old('email', $getRecord->email) }}" required
                                                    placeholder="Email">
                                                <div class="text-danger">{{ $errors->first('email') }}</div>
                                            </div>

                                            <div class="form-group">
                                                <label>Password</label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="Enter new password if you want to change">
                                                <small class="form-text text-muted">Leave blank to keep the current
                                                    password.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ✅ Footer buttons -->
                                <div class="card-footer  ">
                                    <button type="button" class="btn btn-success btn-sm"
                                        onclick="confirmUpdate(this.form)">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                    <a href="{{ url('teacher/my_student') }}" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
                confirmButtonColor: '#28a745',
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
