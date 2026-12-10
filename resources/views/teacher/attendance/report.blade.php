@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Attendance Report Teacher<span style="color:blue">(Total:{{ $getRecord->total() }})</span></h1>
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
                                <h3 class="card-title">Search Attendance Report</h3>
                            </div>
                            <form method="get" action="">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label>Class</label>
                                            <select class="form-control" name="class_id">
                                                <option value="">Select</option>
                                                @foreach ($getClass as $class)
                                                    <option
                                                        {{ Request::get('class_id') == $class->class_id ? 'selected' : '' }}
                                                        value="{{ $class->class_id }}">{{ $class->class_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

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
                                            <label>Student ID</label>
                                            <input type="text" class="form-control"
                                                value="{{ Request::get('student_id') }}" name="student_id"
                                                placeholder="Student ID">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>Student Name</label>
                                            <input type="text" class="form-control"
                                                value="{{ Request::get('student_name') }}" name="student_name"
                                                placeholder="Student Name">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('teacher/attendance/report') }}" class="btn btn-success"
                                                style="margin-top: 30px;">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>


                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Student List</h3>
                                <form action="{{ url('teacher/attendance/report_export_excel') }}" method="post"
                                    style="float: right;">
                                    {{ csrf_field() }}

                                    <input type="hidden" name="student_id" value="{{ Request::get('student_id') }}">
                                    <input type="hidden" name="student_name" value="{{ Request::get('student_name') }}">
                                    <input type="hidden" name="student_last_name"
                                        value="{{ Request::get('student_last_name') }}">
                                    <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">
                                    <input type="hidden" name="start_attendance_date"
                                        value="{{ Request::get('start_attendance_date') }}">
                                    <input type="hidden" name="end_attendance_date"
                                        value="{{ Request::get('end_attendance_date') }}">
                                    <input type="hidden" name="attendance_type"
                                        value="{{ Request::get('attendance_type') }}">


                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </button>
                                </form>
                            </div><!-- /.card-header -->

                            <div class="card-body p-0" style="overflow: auto;">
                                @if ($getRecord->isEmpty())
                                    <div class="alert alert-warning text-center">
                                        <strong>No results found!</strong>
                                    </div>
                                @endif
                                <table class="table table-striped">
                                    <thead>
                                        <tr>

                                            <th>Student ID</th>
                                            <th>Student Name</th>
                                            <th>Class Name</th>
                                            <th>Attendance Type</th>
                                            <th>Attendance Date</th>
                                            <th>Created By</th>
                                            <th>Created Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($getRecord))
                                            @forelse($getRecord as $value)
                                                <tr>
                                                    <td>{{ $value->student_id }}</td>
                                                    <td>{{ $value->student_name }} {{ $value->student_last_name }}</td>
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
                                                    <td>{{ $value->created_name }}</td>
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
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Attendance Summary Chart</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="attendanceChart" width="400" height="50"></canvas>
                    </div>
                </div>

            </div>
        </section>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('attendanceChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar', // 🔹 changed from 'doughnut' to 'bar'
            data: {
                labels: ['Present', 'Late', 'Absent'],
                datasets: [{
                    label: 'Attendance Count',
                    data: [{{ $present }}, {{ $late }}, {{ $absent }}],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.7)', // Present
                        'rgba(255, 206, 86, 0.7)', // Late
                        'rgba(255, 99, 132, 0.7)' // Absent
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Attendance/Students'
                        },
                        ticks: {
                            precision: 0 // ensures no decimal values
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Attendance Type'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false // hide top legend
                    },
                    title: {
                        display: true,
                        text: 'Attendance Summary for Selected Filters'
                    }
                }
            }
        });
    </script>
@endsection
