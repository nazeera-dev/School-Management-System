@extends('layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <a href="{{ url('parent/my_student') }}" class="btn btn-secondary btn-lg float-right">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <h1>My Exam Timetable <span style="color:blue">({{ $getStudent->name }}
                                {{ $getStudent->last_name }} )</span></h1>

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
                                <div class="card-header">
                                    <h3 class="card-title">{{ $value['exam_name'] }}</h3>
                                    <a class="btn btn-primary btn-sm float-right" target="_blank"
                                        href="{{ url('parent/my_exam_result/print?exam_id=' . $value['exam_id'] . '&student_id=' . $getStudent->id) }}">
                                        Print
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
                                            @php
                                                $totalMarks = 0;
                                                $full_marks = 0;
                                                $result_validation = 0;
                                            @endphp

                                            @foreach ($value['subject'] as $exam)
                                                @php
                                                    // Ensure practical and exam marks are set correctly
                                                    $practicalMarks = $exam['practical'] ?? 0; // Default to 0 if practical marks are missing
                                                    $examMarks = $exam['exam'] ?? 0; // Default to 0 if exam marks are missing

                                                    // Calculate total marks for the subject
                                                    $subjectTotalMarks = $practicalMarks + $examMarks;

                                                    // Add to totals for all subjects
                                                    $totalMarks += $subjectTotalMarks;
                                                    $full_marks += $exam['full_marks'];
                                                @endphp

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
                                                        <span
                                                            style="color: blue; font-weight: bold;">{{ $subjectTotalMarks }}</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            // Get grade based on total marks
                                                            $getGrade = App\Models\MarksGradeModel::getGrade(
                                                                $subjectTotalMarks,
                                                            );
                                                        @endphp

                                                        <span style="font-weight: bold;">
                                                            @if (!empty($getGrade))
                                                                {{ $getGrade }}
                                                            @endif

                                                            @if ($getGrade == 'F')
                                                                <span style="color:red; font-weight: bold;">(Fail)</span>
                                                                @php
                                                                    $result_validation = 1;
                                                                @endphp
                                                            @else
                                                                <span style="color:green; font-weight: bold;">(Pass)</span>
                                                            @endif
                                                        </span>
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
    </div>
@endsection
