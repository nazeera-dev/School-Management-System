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
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $TotalStudent }}</h3>

                                <p>Total Student</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <a href="{{ url('admin/student/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>


                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>{{ $TotalTeacher }}</h3>


                                <p>Total Teachers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <a href="{{ url('admin/teacher/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $TotalAdmin }}</h3>

                                <p>Total Admin</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <a href="{{ url('admin/admin/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>


                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>{{ $TotalParent }}</h3>

                                <p>Total Parents</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <a href="{{ url('admin/parent/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $TotalExam }}</h3>

                                <p>Total Exam</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <a href="{{ url('admin/examinations/exam/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-secondary">
                            <div class="inner">
                                <h3>{{ $TotalSubject }}</h3>

                                <p>Total Subject</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <a href="{{ url('admin/subject/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $TotalClass }}</h3>

                                <p>Total Class</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-school"></i>
                            </div>
                            <a href="{{ url('admin/class/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-dark">
                            <div class="inner">
                                <h3>{{ $TotalPrincipal }}</h3>

                                <p>Total Principal</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-school"></i>
                            </div>
                            <a href="{{ url('admin/principal/list') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                </div>

                <div class="row mt-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 rounded-lg" style="background: #f8f9fa;">
                            <div
                                class="card-header bg-dark  text-white py-2 d-flex justify-content-center align-items-center">
                                <h5 class="card-title mb-0 ">
                                    <i class="fas fa-chart-bar"></i> Today's Attendance Summary
                                </h5>

                            </div>
                            <div class="card-body p-3">
                                <canvas id="todayAttendanceChart" height="160"></canvas>

                                <div class="text-center mt-3">
                                    <span class="badge bg-success me-2">Present: {{ $TodayPresent ?? 0 }}</span>
                                    <span class="badge bg-warning text-dark me-2">Late: {{ $TodayLate ?? 0 }}</span>
                                    <span class="badge bg-danger">Absent: {{ $TodayAbsent ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>


        </section>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('todayAttendanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Present', 'Late', 'Absent'],
                datasets: [{
                    label: 'Students',
                    data: [{{ $TodayPresent }}, {{ $TodayLate }}, {{ $TodayAbsent }}],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.7)', // Green - Present
                        'rgba(255, 193, 7, 0.7)', // Yellow - Late
                        'rgba(220, 53, 69, 0.7)' // Red - Absent
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)'
                    ],
                    borderWidth: 1,
                    borderRadius: 8,
                    barThickness: 60
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: "Today's Attendance Summary"
                    }
                }
            }
        });
    </script>
@endsection
