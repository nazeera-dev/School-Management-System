@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Exam Schedule </h1>
                    </div>
                    <div class="col-sm-6" style="text-align: right;">
                        <a href="{{ url('admin/examinations/exam/add') }}" class="btn btn-primary">Add New Exam</a>
                    </div>

                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card  ">
                            <div class="card-header">
                                <h3 class="card-title">Search Exam Schedule </h3>
                            </div>
                            <form method="get" action="">
                                <div class="card-body">
                                    <div class="row">

                                        <div class="form-group col-md-3">
                                            <label>Exam</label>
                                            <select class="form-control" name="exam_id" required>
                                                <option value="">Select</option>
                                                @foreach ($getExam as $exam)
                                                    <option {{ Request::get('exam_id') == $exam->id ? 'selected' : '' }}
                                                        value="{{ $exam->id }}">{{ $exam->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Class</label>
                                            <select class="form-control" name="class_id" required>
                                                <option value="">Select</option>
                                                @foreach ($getClass as $class)
                                                    <option {{ Request::get('class_id') == $class->id ? 'selected' : '' }}
                                                        value="{{ $class->id }}">{{ $class->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>





                                        <div class="form-group col-md-3">
                                            <button class="btn btn-primary" type="submit"
                                                style="margin-top: 30px;">Search</button>
                                            <a href="{{ url('admin/examinations/exam_schedule') }}" class="btn btn-success"
                                                style="margin-top: 30px;">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        @include('layouts._message')



                        @if (!empty($getRecord))
                            <form action="{{ url('admin/examinations/exam_schedule_insert') }}" method="post">
                                {{ csrf_field() }}
                                <input type="hidden" name="exam_id" value="{{ Request::get('exam_id') }}">
                                <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">


                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title"> Exam Schedules </h3>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body p-0">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Subject Name</th>
                                                    <th>Exam Date</th>
                                                    <th>Start Time</th>
                                                    <th>End Time</th>
                                                    <th>Hall Number</th>
                                                    <th>Full Marks</th>
                                                    <th>Pass Marks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <tbody>
                                                @php
                                                    $i = 1;
                                                @endphp
                                                @foreach ($getRecord as $value)
                                                    <tr>
                                                        <td>{{ $value['subject_name'] }}
                                                            <input type="hidden" class="form-control"
                                                                value="{{ $value['subject_id'] }}"
                                                                name="schedule[{{ $i }}][subject_id]">
                                                        </td>
                                                        <td>
                                                            <input type="date" class="form-control"
                                                                value="{{ $value['exam_date'] }}"
                                                                name="schedule[{{ $i }}][exam_date]">
                                                        </td>
                                                        <td>
                                                            <input type="time" class="form-control"
                                                                value="{{ $value['start_time'] }}"
                                                                name="schedule[{{ $i }}][start_time]">
                                                        </td>
                                                        <td>
                                                            <input type="time" class="form-control"
                                                                value="{{ $value['end_time'] }}"
                                                                name="schedule[{{ $i }}][end_time]">
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value['room_number'] }}"
                                                                name="schedule[{{ $i }}][room_number]">
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value['full_marks'] }}"
                                                                name="schedule[{{ $i }}][full_marks]">
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value['passing_mark'] }}"
                                                                name="schedule[{{ $i }}][passing_mark]">
                                                        </td>
                                                    </tr>
                                                    @php
                                                        $i++;
                                                    @endphp
                                                @endforeach
                                            </tbody>

                                            </tbody>
                                        </table>
                                        <div style="text-align: center; padding: 20px;">
                                            <button class="btn btn-primary">Submit</button>
                                        </div>




                                    </div>
                                    <!-- /.card-body -->
                                </div>
                            </form>

                            <div class="card-tools" style="text-align: center; padding: 10px;">
                                <form method="POST" action="{{ url('admin/examinations/exam_schedule_delete') }}"
                                    onsubmit="return confirm('Are you sure you want to delete all schedules for this exam and class?')">
                                    @csrf
                                    <input type="hidden" name="exam_id" value="{{ Request::get('exam_id') }}">
                                    <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i> Delete All
                                    </button>
                                </form>
                            </div>
                        @endif
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
@endsection
