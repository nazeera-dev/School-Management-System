@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1 class="m-0">Dashboard</h1>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Small boxes (Stat box) -->
                <div class="row">



                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $TotalSubject }}</h3>

                                <p>My Total Subject</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <a href="{{ url('student/my_subject') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>{{ $TotalNotice }}</h3>

                                <p>Notices</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                            <a href="{{ url('student/my_notice_board') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>


                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $TotalAttendancePresent }}</h3>

                                <p>Total Attendance (Present)</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <a href="{{ url('student/my_attendance') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3> {{ $NextExamDate }}</h3>
                                <p>Upcoming Exam : {{ $NextExamName }}</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <a href="{{ url('student/my_attendance') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="row mt-1 text-center">
                    <div class="col-md-3 col-lg-4"> </div>
                    <div class="col-md-3 col-lg-4" style=>
                        <div class="card shadow-sm border-0 rounded-lg" style="background: #f8f9fa; ">
                            <div
                                class="card-header bg-secondary text-white py-2 d-flex justify-content-center align-items-center">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-pie"></i> My Attendance Overview
                                </h5>
                            </div>

                            <div class="card-body p-3">
                                @if ($TotalAttendancePresent + $TotalAttendanceLate + $TotalAttendanceAbsent > 0)
                                    <canvas id="studentAttendanceChart" height="140"></canvas>

                                    <div class="text-center mt-3">
                                        <span class="badge bg-success me-2">Present: {{ $TotalAttendancePresent }}</span>
                                        <span class="badge bg-warning text-dark me-2">Late:
                                            {{ $TotalAttendanceLate }}</span>
                                        <span class="badge bg-danger">Absent: {{ $TotalAttendanceAbsent }}</span>
                                    </div>
                                @else
                                    <div class="text-center text-muted py-4">
                                        <p><i class="fas fa-info-circle"></i> No attendance records found yet.</p>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        @if ($TotalAttendancePresent + $TotalAttendanceLate + $TotalAttendanceAbsent > 0)
            const ctxStudent = document.getElementById('studentAttendanceChart').getContext('2d');
            new Chart(ctxStudent, {
                type: 'doughnut',
                data: {
                    labels: ['Present', 'Late', 'Absent'],
                    datasets: [{
                        label: 'Attendance Days',
                        data: [{{ $TotalAttendancePresent }}, {{ $TotalAttendanceLate }},
                            {{ $TotalAttendanceAbsent }}
                        ],
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.8)', // Green
                            'rgba(255, 193, 7, 0.8)', // Yellow
                            'rgba(220, 53, 69, 0.8)' // Red
                        ],
                        borderColor: [
                            'rgba(40, 167, 69, 1)',
                            'rgba(255, 193, 7, 1)',
                            'rgba(220, 53, 69, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'false'
                        },
                        title: {
                            display: true,
                            text: 'My Attendance Summary'
                        }
                    }
                }
            });
        @endif
    </script>
@endsection
