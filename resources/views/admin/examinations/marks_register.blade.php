@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1> Marks Register </h1>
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
                                <h3 class="card-title">Search Marks Register</h3>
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
                                            <a href="{{ url('/admin/examinations/marks_register') }}"
                                                class="btn btn-success" style="margin-top: 30px;">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        @include('layouts._message')

                        @if (!empty($getSubject) && !empty($getSubject->count()))
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"> Marks Register </h3>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body p-0 " style="overflow:auto;">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>STUDENT NAME</th>
                                                @foreach ($getSubject as $subject)
                                                    <th>
                                                        {{ $subject->subject_name }} <br />
                                                        {{ $subject->subject_type }} : {{ $subject->passing_mark }} /
                                                        {{ $subject->full_marks }}
                                                    </th>
                                                @endforeach
                                                <th>ACTION</th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            @if (!empty($getStudent) && !empty($getStudent->count()))
                                                @foreach ($getStudent as $student)
                                                    <form name="post" class="SubmitForm">
                                                        {{ csrf_field() }}


                                                        <input type="hidden" name="student_id"
                                                            value="{{ $student->id }}">
                                                        <input type="hidden" name="exam_id"
                                                            value="{{ Request::get('exam_id') }}">
                                                        <input type="hidden" name="class_id"
                                                            value="{{ Request::get('class_id') }}">
                                                        <tr>


                                                            <td>{{ $student->name }} {{ $student->last_name }}</td>
                                                            @php
                                                                $i = 1;
                                                                $totalStudentMark = 0;

                                                                $totalFullMarks = 0;
                                                                $totalPassingMark = 0;
                                                                $pass_fail_validation = 0;

                                                            @endphp
                                                            @foreach ($getSubject as $subject)
                                                                @php
                                                                    $totalMark = 0;
                                                                    $totalFullMarks =
                                                                        $totalFullMarks + $subject->full_marks;
                                                                    $totalPassingMark =
                                                                        $totalPassingMark + $subject->passing_mark;
                                                                    $getMark = $subject->getMark(
                                                                        $student->id,
                                                                        Request::get('exam_id'),
                                                                        Request::get('class_id'),
                                                                        $subject->subject_id,
                                                                    );
                                                                    if (!empty($getMark)) {
                                                                        $totalMark =
                                                                            $getMark->exam + $getMark->practical;
                                                                    }

                                                                    $totalStudentMark = $totalStudentMark + $totalMark;
                                                                    $getGrade = App\Models\MarksGradeModel::getGrade(
                                                                        $totalMark,
                                                                    );

                                                                @endphp

                                                                <td>
                                                                    <div style="margin-bottom: 10px;">
                                                                        Exam
                                                                        <input type="hidden"
                                                                            name="mark[{{ $i }}][full_marks]"
                                                                            value="{{ $subject->full_marks }}">
                                                                        <input type="hidden"
                                                                            name="mark[{{ $i }}][passing_mark]"
                                                                            value="{{ $subject->passing_mark }}">



                                                                        <input type="hidden"
                                                                            name="mark[{{ $i }}][id]"
                                                                            value="{{ $subject->id }}">
                                                                        <input type="hidden"
                                                                            name="mark[{{ $i }}][subject_id]"
                                                                            value="{{ $subject->subject_id }}">
                                                                        <input type="text"
                                                                            name="mark[{{ $i }}][exam]"
                                                                            style="width:200px;"
                                                                            id="exam{{ $student->id }}{{ $subject->subject_id }}"
                                                                            style="width:200px" placeholder="Enter Marks"
                                                                            value="{{ !empty($getMark->exam) ? $getMark->exam : '' }}"
                                                                            class="form-control">
                                                                    </div>




                                                                    <div style="margin-bottom: 10px;">
                                                                        practical
                                                                        <input type="text"
                                                                            name="mark[{{ $i }}][practical]"
                                                                            id="practical{{ $student->id }}{{ $subject->subject_id }}"
                                                                            style="width:200px;" placeholder="Enter Marks"
                                                                            value="{{ !empty($getMark->practical) ? $getMark->practical : '' }}"
                                                                            class="form-control">
                                                                    </div>
                                                                    <div style="margin-bottom: 10px;">
                                                                        <button type="button"
                                                                            class="btn btn-primary SaveSingleSubject"
                                                                            id="{{ $student->id }}"
                                                                            data-val="{{ $subject->subject_id }}"
                                                                            data-exam="{{ Request::get('exam_id') }}"
                                                                            data-schedule="{{ $subject->id }}"
                                                                            data-class="{{ Request::get('class_id') }}">
                                                                            Save
                                                                        </button>
                                                                    </div>

                                                                    <div>

                                                                    </div>
                                                                    @if (!empty($getMark))
                                                                        <div style="margin-bottom: 10px;">
                                                                            <b>Total Mark :</b> {{ $totalMark }} <br />


                                                                            <b>Grade :</b>
                                                                            @if (!empty($getGrade))
                                                                                {{ $getGrade }} <br>

                                                                                @if ($getGrade == 'F')
                                                                                    Result: <span
                                                                                        style="color:red; font-weight: bold;">Fail</span>
                                                                                @else
                                                                                    Result: <span
                                                                                        style="color:green; font-weight: bold;">Pass</span>
                                                                                @endif
                                                                            @endif

                                                                            <br>


                                                                        </div>
                                                                    @endif





                                                                </td>
                                                                @php
                                                                    $i++;

                                                                @endphp
                                                            @endforeach
                                                            <td style="min-width: 250px;">
                                                                <button type="submit" class="btn btn-success">Save</button>

                                                                <a class="btn btn-primary  " target="_blank"
                                                                    href="{{ url('admin/my_exam_result/print?exam_id=' . Request::get('exam_id') . '&student_id=' . $student->id) }}">
                                                                    Print
                                                                </a>
                                                                <br />
                                                                <br />
                                                                <b> Total Subject Mark : </b> {{ $totalFullMarks }}
                                                                <br />
                                                                <b> Total Passing Mark : </b> {{ $totalPassingMark }}
                                                                <br />
                                                                <b> Total Student Mark : </b> {{ $totalStudentMark }}
                                                                <br />
                                                                @php
                                                                    $percentage =
                                                                        ($totalStudentMark * 100) / $totalFullMarks;
                                                                @endphp

                                                                <br />
                                                                <b>Percentage :</b> {{ round($percentage, 2) }}%
                                                                <br />


                                                                <b>Rank :</b> {{ $getMark->rank ?? 'N/A' }}

                                                                <br />





                                                                @if (!empty($totalStudentMark) && $totalStudentMark > 0)
                                                                    @if ($totalStudentMark < $totalPassingMark)
                                                                        <span
                                                                            style="color:red;font-weight:bold;">Fail</span>
                                                                    @else
                                                                        <span
                                                                            style="color:green;font-weight:bold;">Pass</span>
                                                                    @endif
                                                                @else
                                                                    <span style="color:gray;font-weight:bold;"> Marks Not
                                                                        Entered</span>
                                                                @endif




                                                            </td>
                                                        </tr>
                                                    </form>
                                                @endforeach
                                            @endif
                                        </tbody>










                                    </table>


                                </div>
                                <!-- /.card-body -->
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

@section('script')
    <script type="text/javascript">
        $('.SubmitForm').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/examinations/submit_marks_register') }}",
                data: $(this).serialize(),
                dataType: "json",
                success: function(data) {
                    alert(data.message);
                    location.reload();
                }
            });
        });


        $('.SaveSingleSubject').click(function(e) {
            var student_id = $(this).attr('id');
            var subject_id = $(this).attr('data-val');
            var exam_id = $(this).attr('data-exam');
            var class_id = $(this).attr('data-class');
            var id = $(this).attr('data-schedule');

            var practical = $('#practical' + student_id + subject_id).val();
            var exam = $('#exam' + student_id + subject_id).val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/examinations/single_submit_marks_register') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    id: id,
                    student_id: student_id,
                    subject_id: subject_id,
                    exam_id: exam_id,
                    class_id: class_id,
                    practical: practical,
                    exam: exam
                },
                dataType: "json",
                success: function(data) {
                    alert(data.message);
                    location.reload();
                }
            });


        });
    </script>
@endsection
