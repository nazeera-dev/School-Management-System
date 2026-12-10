@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row align-items-center mb-3">
                    <div class="col-md-11">
                        <h1 class="mb-2">

                            Child's Attendance
                            <span class="text-primary">
                                ({{ $getStudent->name }} {{ $getStudent->last_name }})
                            </span>
                        </h1>
                        <div class="d-flex justify-content-center align-items-center mt-3"
                            style="font-size: 30px; gap: 25px;">
                            <span class="badge bg-success px-4 py-2 fs-6">
                                <i class="fas fa-user-check"></i> Present: {{ $TotalAttendancePresent }}
                            </span>
                            <span class="badge bg-warning text-dark px-4 py-2 fs-6">
                                <i class="fas fa-clock"></i> Late: {{ $TotalAttendanceLate }}
                            </span>
                            <span class="badge bg-danger px-4 py-2 fs-6">
                                <i class="fas fa-user-times"></i> Absent: {{ $TotalAttendanceAbsent }}
                            </span>
                        </div>


                    </div>

                    <div class="col-md-1 text-md-end text-center mt-3 mt-md-0">
                        <a href="{{ url('parent/my_student') }}" class="btn btn-secondary btn-lg shadow-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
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
                                <h3 class="card-title">Search My Attendance </h3>
                            </div>
                            <form method="get" action="">
                                <div class="card-body">
                                    <div class="row">


                                        <div class="form-group col-md-3">
                                            <label>Start Attendance Date</label>
                                            <input type="date" class="form-control"
                                                value="{{ Request::get('start_attendance_date') }}"
                                                name="start_attendance_date">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>End Attendance Date</label>
                                            <input type="date" class="form-control"
                                                value="{{ Request::get('end_attendance_date') }}"
                                                name="end_attendance_date">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>Attendance Type</label>
                                            <select class="form-control" name="attendance_type">
                                                <option value="">Select</option>
                                                <option {{ Request::get('attendance_type') == 1 ? 'selected' : '' }}
                                                    value="1">Present</option>
                                                <option {{ Request::get('attendance_type') == 2 ? 'selected' : '' }}
                                                    value="2">Late</option>
                                                <option {{ Request::get('attendance_type') == 3 ? 'selected' : '' }}
                                                    value="3">Absent</option>

                                            </select>
                                        </div>



                                        <div class="form-group col-md-3">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('parent/my_student/attendance/' . $getStudent->id) }}"
                                                class="btn btn-success" style="margin-top: 30px;">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>


                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">My Attendance </h3>
                            </div><!-- /.card-header -->

                            <div class="card-body p-0" style="overflow: auto;">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>



                                            <th>Class Name</th>
                                            <th>Attendance Type</th>
                                            <th>Attendance Date</th>

                                            <th>Created Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($getRecord))
                                            @forelse($getRecord as $value)
                                                <tr>

                                                    <td> {{ $value->class_name }}</td>
                                                    <td>
                                                        @if ($value->attendance_type == 1)
                                                            Present
                                                        @elseif($value->attendance_type == 2)
                                                            Late
                                                        @elseif($value->attendance_type == 3)
                                                            Absent
                                                        @endif
                                                    </td>
                                                    <td>{{ date('d-m-Y', strtotime($value->attendance_date)) }}</td>

                                                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="100%">No records found</td>
                                                </tr>
                                            @endforelse
                                        @else
                                            <tr>
                                                <td colspan="100%">No records found</td>
                                            </tr>
                                        @endif




                                    </tbody>
                                </table>
                                @if (!empty($getRecord))
                                    <div style="padding: 10px; float: right;">
                                        {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
                                    </div>
                                @endif

                            </div>
                        </div>









                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('script')
@endsection
