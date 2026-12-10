@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>My Exam Result </h1>
                    </div>


                </div>
            </div><!-- /.container-fluid -->
        </section>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    @foreach ($getRecord as $value)
                        <div class="col-md-12">
                            <div class="card">


                                <div class="card-header bg-dark text-white">
                                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> {{ $value['exam_name'] }}</h5>
                                    <a class="btn btn-warning btn-sm   float-right" target="_blank"
                                        href="{{ url('student/my_exam_result/print?exam_id=' . $value['exam_id'] . '&student_id=' . Auth::user()->id) }}">
                                        <i class="fas fa-print"></i> Print
                                    </a>
                                </div>

                                <div class="card-body p-0">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Subject Name</th>
                                                <th>Exam Marks</th>
                                                <th>Practical Marks</th>
                                                <th>Total Marks</th>
                                                <th>Result</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($value['subject'] as $exam)
                                                <tr>
                                                    <td style="width:200px">{{ $exam['subject_name'] }}</td>
                                                    <td>{{ $exam['exam'] }}</td>
                                                    <td>
                                                        @if (empty($exam['practical']))
                                                            -
                                                        @else
                                                            {{ $exam['practical'] }}
                                                        @endif
                                                    </td>

                                                    <td>
                                                        <span style="color: blue; font-weight: bold;">
                                                            {{ $exam['AllSubjectMarks'] }} </span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $getGrade = App\Models\MarksGradeModel::getGrade(
                                                                $exam['AllSubjectMarks'],
                                                            );
                                                        @endphp
                                                        {{ $getGrade }}
                                                        @if ($getGrade == 'F')
                                                            <span style="color: red; font-weight: bold;">(Fail)</span>
                                                        @else
                                                            <span style="color: green; font-weight: bold;">(Pass)</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @php
                                                $totalMarks = array_sum(
                                                    array_column($value['subject'], 'AllSubjectMarks'),
                                                );

                                                $totalPassingMarks = array_sum(
                                                    array_column($value['subject'], 'passing_mark'),
                                                );
                                                $fullMarks = array_sum(array_column($value['subject'], 'full_marks'));
                                                $averagePercentage =
                                                    $fullMarks > 0 ? ($totalMarks * 100) / $fullMarks : 0;
                                                $finalResult = $totalMarks > $totalPassingMarks ? 'Pass' : 'Fail';
                                            @endphp

                                            <tr>

                                                <td colspan="2"> <b>Average: {{ round($averagePercentage, 2) }}%</b>
                                                </td>
                                                <td colspan="1"> <b>Rank: {{ $exam['rank'] }}</b>
                                                </td>

                                                <td colspan="2"> <b>Grand
                                                        Total : </b> <span style="color: blue; font-weight: bold;">
                                                        <b>{{ $totalMarks }}</b></span>
                                                </td>




                                            </tr>

                                            <tr>
                                                <td colspan="2"><b>Cut-out marks : {{ $totalPassingMarks }}</b>
                                                </td>
                                                <td colspan="1"> <b> Grand Total:
                                                        {{ $totalMarks }}/{{ $fullMarks }}</b> </td>
                                                <td colspan="2" style=" ">
                                                    @if ($finalResult == 'Pass')
                                                        <b>Overall
                                                            Result:</b>
                                                        <span style="color: green; font-weight: bold; font-size: larger;">
                                                            PASS</span>
                                                    @else
                                                        <b>Overall
                                                            Result:</b> <span
                                                            style="color: red; font-weight: bold; font-size: larger;">
                                                            FAIL</span>
                                                    @endif
                                                </td>

                                            </tr>


                                            <tr>


                                                <td colspan="5" style="text-align: center"> <b> Comment : </b>
                                                    @if ($averagePercentage < 30)
                                                        <span style="color: red; font-weight: bold;">Additional Effort
                                                            Required</span>
                                                    @elseif ($averagePercentage >= 30 && $averagePercentage < 55)
                                                        <span style="color: orange; font-weight: bold;">Needs
                                                            Improvement</span>
                                                    @elseif ($averagePercentage >= 55 && $averagePercentage < 75)
                                                        <span style="color: blue; font-weight: bold;">Satisfactory</span>
                                                    @elseif ($averagePercentage >= 75 && $averagePercentage < 85)
                                                        <span style="color: green; font-weight: bold;">Good</span>
                                                    @elseif ($averagePercentage >= 85)
                                                        <span style="color: blue; font-weight: bold;">Excellent</span>
                                                    @endif
                                                </td>
                                            </tr>


                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>



            </div>


        </section>


        <!-- /.content -->
    </div>
@endsection
