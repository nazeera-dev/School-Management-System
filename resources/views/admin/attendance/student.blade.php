@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Student Attendance</h1>
                    </div>
                </div>
            </div>
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- /.col -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Search Student Attendance</h3>
                            </div>
                            <form method="get" action="">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label>Class</label>
                                            <select class="form-control" name="class_id" id="getClass" required>
                                                <option value="">Select</option>
                                                @foreach ($getClass as $class)
                                                    <option {{ Request::get('class_id') == $class->id ? 'selected' : '' }}
                                                        value="{{ $class->id }}">{{ $class->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Attendance Date</label>
                                            <input type="date" class="form-control" id="getAttendanceDate"
                                                value="{{ Request::get('attendance_date') }}" required
                                                name="attendance_date">
                                        </div>


                                        <div class="form-group col-md-3">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('admin/attendance/student') }}" class="btn btn-success"
                                                style="margin-top: 30px;">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>


                        @if (!empty(Request::get('class_id')) && !empty(Request::get('attendance_date')))
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Student List</h3>
                                </div><!-- /.card-header -->

                                <div class="card-body p-0" style="overflow: auto;">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Roll Number</th>
                                                <th>Student ID</th>
                                                <th>Student Name</th>
                                                <th>Student Attendance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($getStudent) && !empty($getStudent->count()))
                                                @foreach ($getStudent as $value)
                                                    @php

                                                        $attendance_type = '';

                                                        $getAttendance = $value->getAttendance(
                                                            $value->id,
                                                            Request::get('class_id'),
                                                            Request::get('attendance_date'),
                                                        );

                                                        // If attendance exists, get the attendance type
                                                        if (!empty($getAttendance)) {
                                                            $attendance_type = $getAttendance->attendance_type;
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $value->roll_number }}</td>
                                                        <td>{{ $value->id }}</td>
                                                        <td>{{ $value->name }}{{ $value->last_name }}</td>
                                                        <td> <label style="margin-right: 10px;">
                                                                <input value="1" type="radio"
                                                                    {{ $attendance_type == '1' ? 'checked' : '' }}
                                                                    data-student="{{ $value->id }}"
                                                                    name="attendance{{ $value->id }}"
                                                                    class="SaveAttendance">
                                                                Present
                                                            </label>
                                                            <label style="margin-right: 10px;">
                                                                <input value="2" type="radio"
                                                                    {{ $attendance_type == '2' ? 'checked' : '' }}
                                                                    data-student="{{ $value->id }}"
                                                                    name="attendance{{ $value->id }}"
                                                                    class="SaveAttendance">
                                                                Late
                                                            </label>
                                                            <label style="margin-right: 10px;">
                                                                <input value="3" type="radio"
                                                                    {{ $attendance_type == '3' ? 'checked' : '' }}
                                                                    data-student="{{ $value->id }}"
                                                                    name="attendance{{ $value->id }}"
                                                                    class="SaveAttendance">
                                                                Absent
                                                            </label>


                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif







                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.SaveAttendance').change(function() {
                const student_id = $(this).data('student');
                const attendance_type = $(this).val();
                const class_id = $('#getClass').val();
                const attendance_date = $('#getAttendanceDate').val();

                // Disable radios temporarily for smoother UX
                $(`input[name="attendance${student_id}"]`).prop('disabled', true);

                $.ajax({
                    type: "POST",
                    url: "{{ url('admin/attendance/student/save') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        student_id,
                        attendance_type,
                        class_id,
                        attendance_date
                    },
                    success: function(data) {
                        // Re-enable after success
                        $(`input[name="attendance${student_id}"]`).prop('disabled', false);

                        // Uncheck others automatically (force UI refresh)
                        $(`input[name="attendance${student_id}"]`).prop('checked', false);
                        $(`input[name="attendance${student_id}"][value="${attendance_type}"]`)
                            .prop('checked', true);

                        // Optional: show smooth success message
                        toastr.success(data.message, "Attendance Updated", {
                            timeOut: 1000,
                            positionClass: "toast-bottom-right"
                        });
                    },
                    error: function() {
                        $(`input[name="attendance${student_id}"]`).prop('disabled', false);
                        toastr.error("Something went wrong!", "Error");
                    }
                });
            });
        });
    </script>
@endsection
