<!DOCTYPE html>
<html>
<head>
    <title>Attendance Alert</title>
</head>
<body>
    <p>Dear Parent,</p>

    <p>This is to inform you that your child <strong>{{ $studentName }}</strong> was marked as
        <strong>{{ $attendanceType }}</strong> on <strong>{{ $attendanceDate }}</strong>.</p>

    <p>Please take necessary action or contact the class teacher if needed.</p>

    <p>Thank you,<br>
    School Administration</p>
</body>
</html>
