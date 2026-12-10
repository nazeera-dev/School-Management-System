@component('mail::message')
    # Attendance Alert

    Dear Parent,<br><br>

    Your child {{ $studentName }} of class {{ $className }}
    was marked {{ $attendanceType }} on {{ $attendanceDate }}

    Class Teacher: {{ $teacherName }}
    Marked By: {{ $markedByName ?? 'System' }}

    Please take necessary action or contact the class teacher if needed

    Thanks,
    {{ config('app.name') }}
@endcomponent
