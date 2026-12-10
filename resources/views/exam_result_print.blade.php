<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $getHeaderSetting = App\Models\SettingModel::getSingle();
    @endphp
    <link href="{{ $getHeaderSetting ? $getHeaderSetting->getFavicon() : '' }}" rel="icon" type="image/jpg" />
    <title>Print Exam Result</title>
    <style>
        @page {
            size: 8.3in 11.7in;
        }

        @page {
            size: A4;
        }

        .margin-bottom {
            margin-bottom: 3px;
        }

        .th {
            border: 1px solid #000;
            padding: 10px;
        }

        .td {
            border: 1px solid #000;
            padding: 3px;
        }

        .text-container {
            text-align: left;
            padding-left: 5px;
        }

        @media print {
            @page {
                margin: 0px;
                margin-left: 20px;
                mardin-right: 20px;
            }
        }

        .table-bg {
            border-collapse: collapse;
            width: 100%;
            font-size: 15px;
            text-align: center;

        }

        .signature {
            display: flex;
            justify-content: center;
            gap: 150px;
            margin-top: 50px;
        }

        .signature div {
            text-align: center;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            width: 200px;
            margin: 0 auto 10px;
            padding-bottom: 50px;
        }
    </style>
</head>

<body>
    {{-- ✅ Watermark for Student/Parent only --}}
    @if ($show_watermark)
        @php
            $positions = [
                ['top' => '20%', 'left' => '40%'],
                ['top' => '40%', 'left' => '20%'],
                ['top' => '40%', 'left' => '60%'],
            ];
        @endphp

        @foreach ($positions as $pos)
            <div
                style="
            position: fixed;
            top: {{ $pos['top'] }};
            left: {{ $pos['left'] }};
            opacity: 0.08;
            font-size: 100px;
            color: #8b1e1e;
            transform: rotate(-30deg);
            z-index: -1;
            white-space: nowrap;
        ">
                Draft
            </div>
        @endforeach
    @endif

    <div id="Page">
        <!-- ✅ Auto Date (Right Corner) -->
        <div style="width: 80%; margin: 20px auto; text-align: right; font-weight: bold;">
            Print Date: {{ date('d/m/Y') }}
        </div>
        <table style="width: 100%; text-align: center;">
            <tr>
                <td width="5%"></td>
                <td width="15%">
                    <img style="width: 110px;" src= "{{ $getSetting->getLogo() }}" alt="School Logo">
                </td>
                <td align="left">
                    <h1>{!! $getSetting->school_name !!}

                </td>
            </tr>
        </table>

        <table style="width: 100%;">
            <tr>
                <td width="5%"></td>
                <td width="70%">

                    <table class="margin-bottom" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td width="27%">Name Of Student :</td>
                                <td style="border-bottom: 1px solid; width: 100%;">
                                    {{ $getStudent->name }} {{ $getStudent->last_name }}
                                </td>

                            </tr>
                        </tbody>
                    </table>

                    <table class="margin-bottom" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td width="23%">Admission No :</td>
                                <td style="border-bottom: 1px solid; width: 100%;">{{ $getStudent->admission_number }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="margin-bottom" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td width="23%">Class :</td>
                                <td style="border-bottom: 1px solid; width: 100%;">{{ $getClass->class_name }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="margin-bottom" style="width: 100%;">
                        <tbody>
                            <tr>

                                <td width="11%">Term :</td>
                                <td style="border-bottom: 1px solid; width: 80%;">{{ $getExam->name }}</td>
                            </tr>
                        </tbody>
                    </table>



                </td>
                <td width="5%"></td>
                <td width="20%" valign="top">
                    <img src="{{ $getStudent->getProfileDirect() }}" style="border-radius: 6px;" height="100px"
                        width="100px">
                    <br>
                    Gender : {{ $getStudent->gender }}
                </td>

            </tr>
        </table>

        <br>
        <div>
            <table class="table-bg">
                <thead>
                    <tr>
                        <th class="th" style="text-align: left">Subject Name</th>
                        <th class="th">Exam Marks</th>
                        <th class="th">Practical Marks</th>
                        <th class="th">Total Marks</th>
                        <th class="th">Result</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($getExamMark as $exam)
                        <tr>
                            <td class="td" style="width:200px; text-align:  left;">{{ $exam['subject_name'] }}</td>
                            <td class="td"> {{ $exam['exam'] }}</td>
                            <td class="td">
                                @if (empty($exam['practical']))
                                    -
                                @else
                                    {{ $exam['practical'] }}
                                @endif
                            </td>

                            <td class="td">
                                <span style="color: blue; font-weight: bold;">
                                    {{ $exam['AllSubjectMarks'] }} </span>
                            </td>
                            <td class="td">
                                @php
                                    $getGrade = App\Models\MarksGradeModel::getGrade($exam['AllSubjectMarks']);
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
                        $totalMarks = array_sum(array_column($getExamMark, 'AllSubjectMarks'));
                        $fullMarks = array_sum(array_column($getExamMark, 'full_marks'));
                        $passingMarks = array_sum(array_column($getExamMark, 'passing_mark'));
                        $averagePercentage = $fullMarks > 0 ? ($totalMarks * 100) / $fullMarks : 0;
                    @endphp

                    <tr>
                        <td class="td" colspan="4" style="  text-align:  right; font-weight:  bold;"> Grand
                            Total: </td>
                        <td class="td" colspan="1"> <b>
                                {{ $totalMarks }}/{{ $fullMarks }}</b> </td>
                    </tr>
                    <tr>
                        <td class="td" colspan="4" style="  text-align:  right; font-weight:  bold;"> Cut-out
                            Marks:
                        </td>
                        <td class="td" colspan="1"> <b>
                                {{ $passingMarks }} </b> </td>
                    </tr>

                    <tr>
                        <td class="td" colspan="4" style="  text-align:  right; font-weight:  bold;"> Average:
                        </td>
                        <td class="td" colspan="1"> <b> {{ round($averagePercentage, 2) }}%</b>
                        </td>
                    </tr>
                    <tr>
                        <td class="td" colspan="4" style="  text-align:  right; font-weight:  bold;">Rank:</td>
                        <td class="td" colspan="1"> <span
                                style="color: blue; font-weight: bold; border: ; font-size: large;">
                                {{ $exam['rank'] }}</span>
                        </td>
                    </tr>


                    <tr>
                        <td class="td" colspan="4" style="  text-align:  right; font-weight:  bold;"> </td>
                        <td class="td" colspan="2">
                            @if ($totalMarks < $passingMarks)
                                <span style="color:red; font-weight: bold;">Fail</span>
                            @else
                                <span style="color:green; font-weight: bold;">Pass</span>
                            @endif

                        </td>

                    </tr>


                </tbody>
            </table>
        </div>


        <table class="margin-bottom mt-2" style="width: 100%;">

            <tbody>
                <tr>
                    <td width="15%">Comment :</td>
                    <td style="  width: 100%;">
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

        <div>
            <p>{{ $getSetting->exam_description }}</p>
        </div>
        <div class="signature">
            <div>
                <div class="signature-line"></div>
                <p>Class Teacher’s Signature</p>
            </div>
            <div>
                <div class="signature-line"></div>
                <p>Principal’s Signature</p>
            </div>
        </div>











    </div>

    <script type="text/javascript">
        window.print();
    </script>

</body>

</html>
