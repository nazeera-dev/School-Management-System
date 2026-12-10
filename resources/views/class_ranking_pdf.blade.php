<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $getHeaderSetting = App\Models\SettingModel::getSingle();
    @endphp
    <link href="{{ $getHeaderSetting ? $getHeaderSetting->getFavicon() : '' }}" rel="icon" type="image/jpg" />
    <title>Class Ranking PDF</title>
    <style>
        @page {
            size: A4;
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
        }

        .table-bg {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            margin-top: 20px;
        }

        .table-bg th,
        .table-bg td {
            border: 1px solid #000;
            padding: 6px;
        }

        h1,
        h3 {
            margin: 0;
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
    {{-- ✅ Header --}}
    @php($setting = \App\Models\SettingModel::getSingle())

    <table style="width: 100%; text-align: center;">
        <tr>










            <td width="15%"> <img style="width: 100px;" src="{{ $setting->getLogo() }}" alt="School Logo"> </td>

            <td>
                <h1>{{ $setting->school_name ?? 'School Name' }}</h1>
                <h3>Class Ranking Report</h3>
            </td>
            <td width="15%"></td>
        </tr>
    </table>

    {{-- ✅ Exam Info --}}
    <table style="width: 100%; margin-top: 15px;">
        <tr>
            <td><strong>Exam:</strong> {{ $exam_name }}</td>
            <td><strong>Class:</strong> {{ $class_name }}</td>
        </tr>
    </table>

    {{-- ✅ Ranking Table --}}
    <table class="table-bg">
        <thead>
            <tr>
                <th>Rank</th>
                <th style="text-align:left;">Student Name</th>
                <th>Total Marks</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($marks as $mark)
                @php($student = \App\Models\User::find($mark->student_id))
                <tr>
                    <td>{{ $mark->rank ?? '-' }}</td>
                    <td style="text-align:left;">
                        {{ $student->name ?? '' }} {{ $student->last_name ?? '' }}
                    </td>
                    <td>{{ $mark->total_obtained ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ✅ Optional Description --}}
    @if (!empty($getSetting->exam_description))
        <p style="margin-top: 25px;">{{ $getSetting->exam_description }}</p>
    @endif

    {{-- ✅ Signature Section --}}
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
</body>

</html>
